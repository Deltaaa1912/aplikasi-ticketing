<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TicketMessageController extends Controller
{
    private function isStaffRequest(Request $request): bool
    {
        if ($request->is('public/*')) {
            return false;
        }
        $user = Auth::user();
        return Auth::check() && in_array($user?->role, ['admin', 'pic', 'supervisi']);
    }

    /**
     * Get messages for a ticket.
     */
    public function index(Request $request, $ticket_id)
    {
        $ticket = Ticket::where('id', $ticket_id)
            ->orWhere('ticket_number', $ticket_id)
            ->firstOrFail();

        $isStaff = $this->isStaffRequest($request);
        $user = $isStaff ? Auth::user() : null;

        // High Security: PIC role strictly CANNOT view chat/messages of unclaimed tickets or tickets assigned to OTHER PICs!
        if ($isStaff && $user?->role === 'pic') {
            $isMyTicket = $ticket->pic && (string)$ticket->pic->user_id === (string)$user->id;
            if (!$isMyTicket) {
                $msg = !$ticket->pic_id
                    ? 'Akses Ditolak! Silakan Claim Task ini terlebih dahulu (atau tunggu penugasan dari Admin) untuk mengakses Live Chat dengan pelapor.'
                    : 'Akses Ditolak! Anda tidak memiliki izin untuk melihat percakapan pada tiket ini karena ditugaskan ke PIC lain.';
                return response()->json([
                    'success' => false,
                    'message' => $msg
                ], 403);
            }
        }

        $query = $ticket->messages()->with(['sender', 'replyTo.sender']);

        // High Security: Pelapor Publik / role === 'user' strictly CANNOT see internal notes!
        if (!$isStaff) {
            $query->where('is_internal', false)
                  ->where('deleted_for_reporter', false);
        }

        $messages = $query->orderBy('created_at', 'asc')->get();

        if ($isStaff && $user) {
            $messages = $messages->reject(function ($msg) use ($user) {
                return in_array((string)$user->id, $msg->deleted_for_staff_ids ?? []);
            })->values();
        }

        return response()->json([
            'success' => true,
            'messages' => $messages->map(function ($msg) use ($isStaff, $user) {
                $isDeletedForAll = (bool)$msg->deleted_for_all_at;
                $ext = (!$isDeletedForAll && $msg->attachment_path) ? strtolower(pathinfo($msg->attachment_path, PATHINFO_EXTENSION)) : null;
                $canModify = $isStaff
                    ? ($msg->sender_type === 'staff' && (string)$msg->sender_id === (string)$user?->id)
                    : ($msg->sender_type === 'user');
                $ageSeconds = $msg->created_at ? Carbon::parse($msg->created_at)->diffInSeconds(Carbon::now(), false) : 999999;

                return [
                    'id' => $msg->id,
                    'reply_to_id' => $msg->reply_to_id,
                    'reply_to' => $msg->replyTo ? [
                        'id' => $msg->replyTo->id,
                        'sender_name' => $msg->replyTo->sender?->nama ?? $msg->replyTo->sender_name ?? 'Pelapor',
                        'message' => $msg->replyTo->deleted_for_all_at
                            ? 'Pesan ini telah dihapus'
                            : \Illuminate\Support\Str::limit($msg->replyTo->message ?: '[Lampiran File]', 80),
                    ] : null,
                    'sender_id' => $msg->sender_id,
                    'sender_name' => $msg->sender?->nama ?? $msg->sender_name ?? 'Pelapor',
                    'sender_type' => $msg->sender_type,
                    'message' => $isDeletedForAll ? 'Pesan ini telah dihapus' : $msg->message,
                    'is_internal' => (bool)$msg->is_internal,
                    'is_edited' => !$isDeletedForAll && (bool)$msg->edited_at,
                    'is_deleted_for_all' => $isDeletedForAll,
                    'can_modify' => $canModify,
                    'can_edit' => $canModify && !$isDeletedForAll,
                    'can_unsend' => $canModify && !$isDeletedForAll && $ageSeconds <= 120,
                    'can_delete_for_all' => $canModify && !$isDeletedForAll && $ageSeconds <= 600,
                    'created_at_ms' => $msg->created_at ? Carbon::parse($msg->created_at)->getTimestampMs() : null,
                    'attachment_url' => (!$isDeletedForAll && $msg->attachment_path) ? Storage::url($msg->attachment_path) : null,
                    'attachment_name' => (!$isDeletedForAll && $msg->attachment_path) ? basename($msg->attachment_path) : null,
                    'attachment_ext' => $ext,
                    'is_image' => in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']),
                    'created_at' => $msg->created_at ? Carbon::parse($msg->created_at)->format('d M Y, H:i') : '-',
                    'time_ago' => $msg->created_at ? Carbon::parse($msg->created_at)->diffForHumans() : '-',
                ];
            })
        ]);
    }

    /**
     * Store a new message or internal note for a ticket.
     */
    public function store(Request $request, $ticket_id)
    {
        $validated = $request->validate([
            'message' => 'nullable|string|max:2000',
            'reply_to_id' => 'nullable|uuid',
            'is_internal' => 'nullable|boolean',
            'sender_name' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|max:10240', // Max 10MB
        ]);

        if ($request->hasFile('attachment')) {
            $ext = strtolower($request->file('attachment')->getClientOriginalExtension());
            $allowedExts = ['jpg', 'jpeg', 'png', 'zip', 'pdf'];
            if (!in_array($ext, $allowedExts)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format file harus berupa gambar (JPG, JPEG, PNG, ZIP) atau PDF.'
                ], 422);
            }
        }

        $msgText = trim($validated['message'] ?? '');
        if ($msgText === '' && !$request->hasFile('attachment')) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan atau lampiran file (foto/PDF) tidak boleh kosong.'
            ], 422);
        }

        $ticket = Ticket::where('id', $ticket_id)
            ->orWhere('ticket_number', $ticket_id)
            ->firstOrFail();

        if (strtolower($ticket->status) === 'closed' || $ticket->feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak! Tiket ini telah ditutup (Closed) atau telah diberi ulasan. Percakapan telah selesai dan tidak dapat menerima pesan baru.'
            ], 422);
        }

        $isStaff = $this->isStaffRequest($request);
        $user = $isStaff ? Auth::user() : null;

        // High Security: PIC role strictly CANNOT send messages to unclaimed tickets or tickets assigned to OTHER PICs!
        if ($isStaff && $user?->role === 'pic') {
            $isMyTicket = $ticket->pic && (string)$ticket->pic->user_id === (string)$user->id;
            if (!$isMyTicket) {
                $msg = !$ticket->pic_id
                    ? 'Akses Ditolak! Anda harus melakukan Claim Task terlebih dahulu (atau diarahkan oleh Admin) sebelum dapat mengirim pesan ke pelapor.'
                    : 'Akses Ditolak! Anda tidak memiliki izin untuk mengirim pesan/catatan pada tiket ini.';
                return response()->json([
                    'success' => false,
                    'message' => $msg
                ], 403);
            }
        }

        // Internal notes can ONLY be set by staff
        $isInternal = $isStaff ? (bool)($validated['is_internal'] ?? false) : false;
        $senderType = $isStaff ? 'staff' : 'user';
        $senderId = $isStaff ? Auth::id() : null;
        $senderName = $isStaff ? Auth::user()->nama : ($validated['sender_name'] ?? 'Pelapor');

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments/messages', 'public');
        }

        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'reply_to_id' => $validated['reply_to_id'] ?? null,
            'sender_id' => $senderId,
            'sender_name' => $senderName,
            'sender_type' => $senderType,
            'message' => $msgText,
            'is_internal' => $isInternal,
            'attachment_path' => $attachmentPath,
        ]);

        // Send Notification if non-internal message
        if (!$isInternal) {
            $recipient = ($senderType === 'user') 
                ? ($ticket->pic?->user?->email ?? $ticket->pic?->user?->nama ?? 'PIC')
                : ($ticket->user?->email ?? $ticket->user?->nama ?? 'Pelapor');

            TicketNotification::create([
                'ticket_id' => $ticket->id,
                'recipient' => $recipient,
                'channel' => 'database',
                'event_type' => 'new_message',
                'send_at' => Carbon::now(),
                'status' => 'sent',
            ]);
        }

        $ext = $attachmentPath ? strtolower(pathinfo($attachmentPath, PATHINFO_EXTENSION)) : null;

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim!',
            'data' => [
                'id' => $message->id,
                'reply_to_id' => $message->reply_to_id,
                'sender_name' => $senderName,
                'sender_type' => $senderType,
                'message' => $message->message,
                'is_internal' => $isInternal,
                'is_edited' => false,
                'is_deleted_for_all' => false,
                'can_modify' => true,
                'can_edit' => true,
                'can_unsend' => true,
                'can_delete_for_all' => true,
                'created_at_ms' => $message->created_at ? Carbon::parse($message->created_at)->getTimestampMs() : null,
                'attachment_url' => $attachmentPath ? Storage::url($attachmentPath) : null,
                'attachment_name' => $attachmentPath ? basename($attachmentPath) : null,
                'attachment_ext' => $ext,
                'is_image' => in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']),
                'created_at' => Carbon::parse($message->created_at)->format('d M Y, H:i'),
                'time_ago' => Carbon::parse($message->created_at)->diffForHumans(),
            ]
        ]);
    }

    /**
     * Edit an existing message.
     */
    public function update(Request $request, $ticket_id, $msg_id)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $ticket = Ticket::where('id', $ticket_id)
            ->orWhere('ticket_number', $ticket_id)
            ->firstOrFail();

        if (strtolower($ticket->status) === 'closed' || $ticket->feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan tidak dapat diedit karena tiket sudah ditutup (Closed) atau telah diberi ulasan.'
            ], 422);
        }

        $msg = TicketMessage::where('ticket_id', $ticket->id)->where('id', $msg_id)->firstOrFail();

        $isStaff = $this->isStaffRequest($request);
        $user = $isStaff ? Auth::user() : null;
        $canModify = $isStaff
            ? ($msg->sender_type === 'staff' && (string)$msg->sender_id === (string)$user?->id)
            : ($msg->sender_type === 'user');

        if (!$canModify) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak! Anda hanya dapat mengedit pesan yang Anda kirim sendiri.'
            ], 403);
        }

        if ($msg->deleted_for_all_at) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan yang telah dihapus tidak dapat diedit.'
            ], 422);
        }

        $msg->update([
            'message' => trim($validated['message']),
            'edited_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil diperbarui!',
            'data' => [
                'id' => $msg->id,
                'message' => $msg->message,
                'is_edited' => true,
            ]
        ]);
    }

    /**
     * Unsend (<= 2 menit) / Delete for Everyone (<= 5 menit) / Delete for Me.
     */
    public function destroy(Request $request, $ticket_id, $msg_id)
    {
        $ticket = Ticket::where('id', $ticket_id)
            ->orWhere('ticket_number', $ticket_id)
            ->firstOrFail();

        $isStaff = $this->isStaffRequest($request);
        $user = $isStaff ? Auth::user() : null;
        if ($isStaff && $user?->role === 'pic') {
            $isMyTicket = $ticket->pic && (string)$ticket->pic->user_id === (string)$user->id;
            if (!$isMyTicket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses Ditolak! Anda tidak memiliki izin pada tiket ini.'
                ], 403);
            }
        }

        if (strtolower($ticket->status) === 'closed' || $ticket->feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan tidak dapat dihapus/ditarik karena tiket sudah ditutup (Closed) atau telah diberi ulasan.'
            ], 422);
        }

        $msg = TicketMessage::where('ticket_id', $ticket->id)->where('id', $msg_id)->firstOrFail();
        $mode = $request->input('mode', 'unsend'); // 'unsend' | 'for_all' | 'for_me'

        // Hapus untuk saya (sendiri) — berlaku untuk pesan siapa saja tanpa batas waktu
        if ($mode === 'for_me') {
            if ($isStaff) {
                $deletedIds = $msg->deleted_for_staff_ids ?? [];
                if (!in_array((string)$user->id, $deletedIds)) {
                    $deletedIds[] = (string)$user->id;
                }
                $msg->update(['deleted_for_staff_ids' => array_values($deletedIds)]);
            } else {
                $msg->update(['deleted_for_reporter' => true]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dihapus untuk Anda.'
            ]);
        }

        $canModify = $isStaff
            ? ($msg->sender_type === 'staff' && (string)$msg->sender_id === (string)$user->id)
            : ($msg->sender_type === 'user');

        if (!$canModify) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak! Anda hanya dapat menarik atau menghapus untuk semua pesan yang Anda kirim sendiri.'
            ], 403);
        }

        if ($msg->deleted_for_all_at) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan ini sudah dihapus sebelumnya.'
            ], 422);
        }

        $ageSeconds = $msg->created_at ? Carbon::parse($msg->created_at)->diffInSeconds(Carbon::now(), false) : 999999;

        if ($mode === 'for_all') {
            if ($ageSeconds > 600) {
                return response()->json([
                    'success' => false,
                    'message' => 'Batas waktu Hapus untuk Semua (10 menit) telah berakhir. Anda hanya dapat menghapus pesan untuk diri sendiri.'
                ], 422);
            }

            if ($msg->attachment_path && Storage::disk('public')->exists($msg->attachment_path)) {
                Storage::disk('public')->delete($msg->attachment_path);
            }

            $msg->update([
                'message' => 'Pesan ini telah dihapus',
                'attachment_path' => null,
                'edited_at' => null,
                'deleted_for_all_at' => Carbon::now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dihapus untuk semua!'
            ]);
        }

        // Default: 'unsend' (maksimal 2 menit)
        if ($ageSeconds > 120) {
            return response()->json([
                'success' => false,
                'message' => 'Batas waktu Tarik Pesan / Unsend (2 menit) telah berakhir. Silakan gunakan Hapus Pesan.'
            ], 422);
        }

        if ($msg->attachment_path && Storage::disk('public')->exists($msg->attachment_path)) {
            Storage::disk('public')->delete($msg->attachment_path);
        }

        // Putuskan relasi reply_to_id jika ada balasan yang mengutip pesan ini
        TicketMessage::where('reply_to_id', $msg->id)->update(['reply_to_id' => null]);
        $msg->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil ditarik (Unsend)!'
        ]);
    }
}

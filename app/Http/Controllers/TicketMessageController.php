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
    /**
     * Get messages for a ticket.
     */
    public function index(Request $request, $ticket_id)
    {
        $ticket = Ticket::where('id', $ticket_id)
            ->orWhere('ticket_number', $ticket_id)
            ->firstOrFail();

        $user = Auth::user();

        // High Security: PIC role strictly CANNOT view chat/messages of tickets assigned to OTHER PICs!
        if ($user?->role === 'pic') {
            $isMyTicket = $ticket->pic && (string)$ticket->pic->user_id === (string)$user->id;
            if (!$isMyTicket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses Ditolak! Anda tidak memiliki izin untuk melihat percakapan pada tiket ini karena ditugaskan ke PIC lain.'
                ], 403);
            }
        }

        $query = $ticket->messages()->with(['sender', 'replyTo.sender']);

        // High Security: Pelapor Publik / role === 'user' strictly CANNOT see internal notes!
        $isStaff = Auth::check() && in_array(Auth::user()->role, ['admin', 'pic', 'supervisi']);
        if (!$isStaff) {
            $query->where('is_internal', false);
        }

        $messages = $query->orderBy('created_at', 'asc')->get();

        return response()->json([
            'success' => true,
            'messages' => $messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'reply_to_id' => $msg->reply_to_id,
                    'reply_to' => $msg->replyTo ? [
                        'id' => $msg->replyTo->id,
                        'sender_name' => $msg->replyTo->sender?->nama ?? $msg->replyTo->sender_name ?? 'Pelapor',
                        'message' => \Illuminate\Support\Str::limit($msg->replyTo->message, 80),
                    ] : null,
                    'sender_id' => $msg->sender_id,
                    'sender_name' => $msg->sender?->nama ?? $msg->sender_name ?? 'Pelapor',
                    'sender_type' => $msg->sender_type,
                    'message' => $msg->message,
                    'is_internal' => (bool)$msg->is_internal,
                    'attachment_url' => $msg->attachment_path ? Storage::url($msg->attachment_path) : null,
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
            'message' => 'required|string|max:2000',
            'reply_to_id' => 'nullable|uuid',
            'is_internal' => 'nullable|boolean',
            'sender_name' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|max:5120', // Max 5MB
        ]);

        $ticket = Ticket::where('id', $ticket_id)
            ->orWhere('ticket_number', $ticket_id)
            ->firstOrFail();

        if (strtolower($ticket->status) === 'closed' || $ticket->feedback) {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak! Tiket ini telah ditutup (Closed) atau telah diberi ulasan. Percakapan telah selesai dan tidak dapat menerima pesan baru.'
            ], 422);
        }

        $user = Auth::user();

        // High Security: PIC role strictly CANNOT send messages to tickets assigned to OTHER PICs!
        if ($user?->role === 'pic') {
            $isMyTicket = $ticket->pic && (string)$ticket->pic->user_id === (string)$user->id;
            if (!$isMyTicket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses Ditolak! Anda tidak memiliki izin untuk mengirim pesan/catatan pada tiket ini.'
                ], 403);
            }
        }

        $isStaff = Auth::check() && in_array(Auth::user()->role, ['admin', 'pic', 'supervisi']);
        
        // Internal notes can ONLY be set by staff
        $isInternal = $isStaff ? (bool)($validated['is_internal'] ?? false) : false;
        $senderType = $isStaff ? 'staff' : 'user';
        $senderId = Auth::id() ?? null;
        $senderName = Auth::check() ? Auth::user()->nama : ($validated['sender_name'] ?? 'Pelapor');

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
            'message' => $validated['message'],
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
                'attachment_url' => $attachmentPath ? Storage::url($attachmentPath) : null,
                'created_at' => Carbon::parse($message->created_at)->format('d M Y, H:i'),
                'time_ago' => Carbon::parse($message->created_at)->diffForHumans(),
            ]
        ]);
    }
}

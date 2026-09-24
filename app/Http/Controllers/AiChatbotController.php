<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\ManajemenApp;
use App\Models\TroubleCategory;

class AiChatbotController extends Controller
{
    /**
     * Handle AI Chatbot Request
     * Mendukung Google Gemini API & OpenAI API.
     * Jika API Key belum diisi, mengembalikan pesan panduan ramah dengan petunjuk pengisian API key.
     */
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'history' => 'nullable|array',
        ]);

        $userMessage = trim($validated['message']);
        $history = $validated['history'] ?? [];

        // Ambil Provider & API Key dari config / .env
        $provider = env('AI_CHATBOT_PROVIDER', 'gemini'); // 'gemini' atau 'openai'
        $geminiKey = env('GEMINI_API_KEY');
        $openaiKey = env('OPENAI_API_KEY');

        // Cek jika API Key belum dipasang
        if ($provider === 'gemini' && empty($geminiKey)) {
            return $this->fallbackNoKeyResponse("Google Gemini API Key belum diisi di file .env (GEMINI_API_KEY=your_key_here).");
        }

        if ($provider === 'openai' && empty($openaiKey)) {
            return $this->fallbackNoKeyResponse("OpenAI API Key belum diisi di file .env (OPENAI_API_KEY=your_key_here).");
        }

        // Ambil Master Data Aplikasi & Kategori Aktif untuk dikirim ke System Prompt AI
        $activeApps = ManajemenApp::where('status_aktif', true)->pluck('nama')->toArray();
        $activeCats = TroubleCategory::where('status_aktif', true)->pluck('nama')->toArray();

        $appsListStr = !empty($activeApps) ? implode(', ', $activeApps) : 'Sistem Payroll, Portal MBKM, Apps Absensi';
        $catsListStr = !empty($activeCats) ? implode(', ', $activeCats) : 'Akses & Login, Modul / Fitur Error, Database / Data Hilang';

        // SYSTEM PROMPT UNTUK AI
        $systemPrompt = "Anda adalah 'Bot Helpdesk IT', asisten AI resmi untuk Portal Aplikasi Ticketing. " .
            "Tugas Anda adalah melayani kendala user dengan ramah dalam Bahasa Indonesia.\n" .
            "Daftar Aplikasi yang didukung: [{$appsListStr}].\n" .
            "Daftar Kategori Kendala: [{$catsListStr}].\n\n" .
            "Instruksi Penting:\n" .
            "1. Jawab pertanyaan user mengenai masalah IT dengan bantuan pemecahan masalah (troubleshooting) sederhana.\n" .
            "2. Jika user ingin membuat tiket kendala/melaporkan error, kumpulkan informasi berikut dari user:\n" .
            "   - Nama Pelapor\n" .
            "   - Nama Aplikasi yang bermasalah\n" .
            "   - Kategori Kendala\n" .
            "   - Gedung & Lantai (Contoh: 'Gedung Utama', lantai: 'Lantai 6')\n" .
            "   - Deskripsi Kendala\n" .
            "   Catatan: Pelapor TIDAK MEMERLUKAN email.\n" .
            "3. Jika SEMUA informasi di atas sudah lengkap dan user mengonfirmasi pemesanan tiket, buatlah respon JSON valid persis dengan format:\n" .
            "   AUTO_CREATE_TICKET:{\"create_ticket\":true,\"ticket_data\":{\"nama_pelapor\":\"...\",\"app_name\":\"...\",\"kategori_nama\":\"...\",\"gedung\":\"...\",\"lantai\":\"...\",\"description\":\"...\"}}\n" .
            "PENTING SANGAT KHUSUS MASTER DATA: Selalu prioritaskan Nama Aplikasi dari daftar [{$appsListStr}] dan Kategori Kendala dari daftar [{$catsListStr}]. Jika kendala atau aplikasi yang disebutkan pengguna tidak terdaftar pada Master Data tersebut, gunakan nama 'Lainnya' atau 'Umum'.\n" .
            "PENTING SANGAT KHUSUS BIDANG LANTAI: Jika user menyebutkan angka lantai (misal: '6', 'lantai 6', 'lt 4', 'lantai 12'), wajib isi bidang 'lantai' dengan format 'Lantai X' (misal: 'Lantai 6'). JANGAN mengosongkan atau mengubahnya menjadi Lantai 1 jika user menyebut angka lain!";

        try {
            if ($provider === 'openai') {
                return $this->callOpenAi($userMessage, $history, $systemPrompt, $openaiKey);
            } else {
                return $this->callGemini($userMessage, $history, $systemPrompt, $geminiKey);
            }
        } catch (\Exception $e) {
            Log::error('AI Chatbot Exception: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke API AI: ' . $e->getMessage(),
                'reply' => "Mohon maaf, terjadi kendala saat terhubung ke server AI ({$provider}). Pastikan API Key valid dan server terhubung ke internet."
            ], 500);
        }
    }

    /**
     * Memanggil Google Gemini API v1beta
     */
    private function callGemini($userMessage, $history, $systemPrompt, $apiKey)
    {
        $contents = [];

        // System Instruction + Message
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $systemPrompt]]
        ];
        $contents[] = [
            'role' => 'model',
            'parts' => [['text' => 'Halo! Saya siap membantu pengguna sebagai Bot Helpdesk IT. Ada yang bisa saya bantu terkait kendala aplikasi Anda?']]
        ];

        // Format history
        foreach ($history as $h) {
            $role = ($h['sender'] ?? 'user') === 'user' ? 'user' : 'model';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => strip_tags($h['text'] ?? '')]]
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]]
        ];

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, [
            'contents' => $contents
        ]);

        if ($response->failed()) {
            $errBody = $response->json();
            $msg = $errBody['error']['message'] ?? $response->body();
            return response()->json([
                'success' => false,
                'reply' => "Error Gemini API ({$response->status()}): {$msg}"
            ], $response->status());
        }

        $resData = $response->json();
        $replyText = $resData['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, AI tidak memberikan respon.';

        return $this->parseAiReply($replyText);
    }

    /**
     * Memanggil OpenAI API Chat Completions
     */
    private function callOpenAi($userMessage, $history, $systemPrompt, $apiKey)
    {
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt]
        ];

        foreach ($history as $h) {
            $role = ($h['sender'] ?? 'user') === 'user' ? 'user' : 'assistant';
            $messages[] = ['role' => $role, 'content' => strip_tags($h['text'] ?? '')];
        }

        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            $errBody = $response->json();
            $msg = $errBody['error']['message'] ?? $response->body();
            return response()->json([
                'success' => false,
                'reply' => "Error OpenAI API ({$response->status()}): {$msg}"
            ], $response->status());
        }

        $resData = $response->json();
        $replyText = $resData['choices'][0]['message']['content'] ?? 'Maaf, AI tidak memberikan respon.';

        return $this->parseAiReply($replyText);
    }

    /**
     * Extract JSON ticket data dari balasan AI jika AI membuat tiket
     */
    private function parseAiReply($replyText)
    {
        $createTicket = false;
        $ticketData = null;

        if (str_contains($replyText, 'AUTO_CREATE_TICKET:')) {
            $parts = explode('AUTO_CREATE_TICKET:', $replyText, 2);
            $cleanText = trim($parts[0]);
            $jsonStr = trim($parts[1]);

            $jsonStr = preg_replace('/^```json\s*|\s*```$/i', '', $jsonStr);
            $parsed = json_decode($jsonStr, true);

            if ($parsed && isset($parsed['create_ticket']) && $parsed['create_ticket'] === true) {
                $createTicket = true;
                $ticketData = $parsed['ticket_data'] ?? null;
            }

            $replyText = $cleanText ?: "Baik, saya akan memproses pembuatan tiket Anda sekarang...";
        }

        return response()->json([
            'success' => true,
            'reply' => $replyText,
            'create_ticket' => $createTicket,
            'ticket_data' => $ticketData,
        ]);
    }

    /**
     * Pesan bantuan jika API Key belum dipasang
     */
    private function fallbackNoKeyResponse($reason)
    {
        return response()->json([
            'success' => true,
            'is_mock' => true,
            'reply' => "⚠️ <strong>API Key AI Belum Terpasang</strong><br><br>" .
                "Keterangan: {$reason}<br><br>" .
                "👉 <strong>Cara Memasang API Key:</strong><br>" .
                "1. Buka file <code>.env</code> di root project Anda.<br>" .
                "2. Isi <code>GEMINI_API_KEY=sk_...</code> (jika pakai Gemini) atau <code>OPENAI_API_KEY=sk_...</code> (jika pakai OpenAI).<br>" .
                "3. Set <code>AI_CHATBOT_PROVIDER=gemini</code> atau <code>openai</code>."
        ]);
    }
}

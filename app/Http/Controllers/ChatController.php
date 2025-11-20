<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function respond(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $message = $request->input('message');

        // Read configured provider from env. Use correct env keys.
        $apiUrl = env('GEMINI_API_URL');
        $apiKey = env('GEMINI_API_KEY');

        // If no provider configured, return a safe friendly reply (200) so frontend can display it.
        if (empty($apiUrl) || empty($apiKey)) {
            return response()->json([
                'ok' => true,
                'reply' => "Halo! Saya Sergunah — ada yang bisa saya bantu?"
            ], 200);
        }

        try {
            // Build a generic JSON payload. Different providers expect different shapes —
            // keep this generic but JSON-encode properly.
            $payload = [
                'input' => $message,
            ];

            $client = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ]);

            if (!empty($apiKey)) {
                $client = $client->withToken($apiKey);
            }

            $res = $client->post($apiUrl, $payload);

            if (!$res->ok()) {
                // try to get response body for more context
                $body = $res->body();
                $status = $res->status();
                logger()->warning("Chat proxy returned non-ok status: {$status} response: {$body}");

                // In debug mode return more details to help developer; otherwise return a friendly message with status
                if (config('app.debug')) {
                    $detail = trim($body) ? ' Response: ' . $body : '';
                    return response()->json([
                        'ok' => false,
                        'reply' => "Maaf, terjadi kesalahan saat menghubungi layanan AI ({$status}).{$detail}"
                    ], 500);
                }

                // User-facing friendly guidance (200 so frontend can render calmly)
                $friendly = "Maaf, layanan AI sedang tidak tersedia. Coba lagi nanti.";
                return response()->json(['ok' => false, 'reply' => $friendly], 200);
            }

            $json = $res->json();

            // Try to extract a sensible text field from common generative responses
            $reply = null;
            if (isset($json['output'])) {
                // e.g. { output: '...' }
                $reply = is_string($json['output']) ? $json['output'] : json_encode($json['output']);
            } elseif (isset($json['candidates']) && is_array($json['candidates']) && isset($json['candidates'][0]['content'])) {
                $reply = $json['candidates'][0]['content'];
            } elseif (isset($json['message'])) {
                $reply = is_string($json['message']) ? $json['message'] : json_encode($json['message']);
            } else {
                $reply = json_encode($json);
            }

            return response()->json(['ok' => true, 'reply' => $reply], 200);
        } catch (\Exception $e) {
            logger()->error('ChatController error: ' . $e->getMessage());
            if (config('app.debug')) {
                return response()->json(['ok' => false, 'reply' => 'Maaf, ada kesalahan pada server saat memproses pesan: ' . $e->getMessage()], 500);
            }
            return response()->json(['ok' => false, 'reply' => 'Maaf, ada kesalahan pada server saat memproses pesan.'], 500);
        }
    }
}

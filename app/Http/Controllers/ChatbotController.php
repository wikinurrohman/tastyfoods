<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . config('services.gemini.key'),
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $request->message]
                            ]
                        ]
                    ]
                ]
            );

            if (!$response->successful()) {
                return response()->json([
                    'reply' => '❌ Gemini error',
                    'debug' => $response->json()
                ], 500);
            }

            return response()->json([
                'reply' =>
                    $response['candidates'][0]['content']['parts'][0]['text']
                    ?? 'Maaf, belum ada jawaban 😥'
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'reply' => '⚠️ Server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\GroqClientException;
use App\Http\Controllers\Controller;
use App\Services\GroqClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LibraryChatController extends Controller
{
    public function __invoke(Request $request, GroqClient $groqClient): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
            'model' => ['nullable', 'string', 'max:120'],
        ]);

        $systemPrompt = 'Anda adalah asisten perpustakaan digital. Jawab singkat, sopan, dan fokus pada buku, peminjaman, dan rekomendasi bacaan. Jika data tidak cukup, jelaskan dengan jujur dan berikan saran yang relevan.';

        try {
            $result = $groqClient->chat([
                [
                    'role' => 'user',
                    'content' => $validated['prompt'],
                ],
            ], $validated['model'] ?? null, $systemPrompt);

            return response()->json([
                'success' => true,
                'data' => [
                    'model' => $result['model'],
                    'reply' => $result['content'],
                ],
            ]);
        } catch (GroqClientException $exception) {
            return response()->json([
                'success' => false,
                'error_code' => 'GROQ_ERROR',
                'message' => $exception->getMessage(),
            ], $exception->status());
        }
    }
}

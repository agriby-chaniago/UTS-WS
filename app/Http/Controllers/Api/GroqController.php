<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\GroqClientException;
use App\Http\Controllers\Controller;
use App\Services\GroqClient;
use Illuminate\Http\Request;

class GroqController extends Controller
{
    public function __invoke(Request $request, GroqClient $groqClient)
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:2000'],
            'model' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            $result = $groqClient->chat([
                [
                    'role' => 'user',
                    'content' => $validated['prompt'],
                ],
            ], $validated['model'] ?? null);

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

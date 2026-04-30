<?php

namespace App\Services;

use App\Exceptions\GroqClientException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class GroqClient
{
    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array{model: string, content: string, raw: array<string, mixed>}
     */
    public function chat(array $messages, ?string $model = null, ?string $systemPrompt = null): array
    {
        $apiKey = (string) config('services.groq.api_key');

        if ($apiKey === '') {
            throw new GroqClientException('GROQ_API_KEY belum dikonfigurasi.', 500);
        }

        try {
            $response = Http::baseUrl((string) config('services.groq.base_url'))
                ->withToken($apiKey)
                ->acceptJson()
                ->timeout((int) config('services.groq.timeout', 30))
                ->retry((int) config('services.groq.retry_times', 2), 200, throw: false)
                ->post('/chat/completions', [
                    'model' => $model ?: (string) config('services.groq.model'),
                    'messages' => $this->buildMessages($messages, $systemPrompt),
                ]);
        } catch (ConnectionException) {
            throw new GroqClientException('Gagal terhubung ke GROQ. Silakan coba lagi.', 504);
        }

        if ($response->status() === 429) {
            throw new GroqClientException('Rate limit GROQ tercapai. Coba beberapa saat lagi.', 429);
        }

        if ($response->failed()) {
            throw new GroqClientException('GROQ mengembalikan error server.', 502);
        }

        /** @var array<string, mixed> $json */
        $json = $response->json();
        $content = data_get($json, 'choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            throw new GroqClientException('Respons GROQ tidak valid.', 502);
        }

        return [
            'model' => (string) data_get($json, 'model', $model ?: config('services.groq.model')),
            'content' => $content,
            'raw' => $json,
        ];
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @param  string|null  $systemPrompt
     * @return array<int, array{role: string, content: string}>
     */
    protected function buildMessages(array $messages, ?string $systemPrompt = null): array
    {
        $systemPrompt = trim((string) ($systemPrompt ?? config('services.groq.system_prompt')));
        $payload = [];

        if ($systemPrompt !== '') {
            $payload[] = [
                'role' => 'system',
                'content' => $systemPrompt,
            ];
        }

        foreach ($messages as $message) {
            $role = $message['role'] ?? null;
            $content = trim((string) ($message['content'] ?? ''));

            if (! in_array($role, ['user', 'assistant'], true) || $content === '') {
                continue;
            }

            $payload[] = [
                'role' => $role,
                'content' => $content,
            ];
        }

        if ($payload === [] || (count($payload) === 1 && $payload[0]['role'] === 'system')) {
            throw new GroqClientException('Pesan chat kosong.', 422);
        }

        return $payload;
    }
}

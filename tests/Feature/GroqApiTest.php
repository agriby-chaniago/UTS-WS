<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GroqApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_call_groq_chat_api(): void
    {
        Http::fake([
            'api.groq.com/*' => Http::response([
                'model' => 'llama-3.1-8b-instant',
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Halo juga!',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/groq/chat', [
                'prompt' => 'Halo',
            ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.reply', 'Halo juga!');
    }

    public function test_groq_chat_api_requires_authentication(): void
    {
        $response = $this->postJson('/api/groq/chat', [
            'prompt' => 'Halo',
        ]);

        $response->assertUnauthorized();
    }

    public function test_groq_chat_api_returns_rate_limit_error(): void
    {
        Http::fake([
            'api.groq.com/*' => Http::response([
                'error' => [
                    'message' => 'Rate limited',
                ],
            ], 429),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/groq/chat', [
                'prompt' => 'Halo',
            ]);

        $response
            ->assertStatus(429)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error_code', 'GROQ_ERROR');
    }
}

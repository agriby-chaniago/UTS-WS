<?php

namespace Tests\Feature;

use App\Livewire\ChatPanel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ChatPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_panel_sends_prompt_and_renders_ai_response(): void
    {
        Http::fake([
            'api.groq.com/*' => Http::response([
                'model' => 'llama-3.1-8b-instant',
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Ini balasan AI.',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(ChatPanel::class)
            ->set('prompt', 'Tolong bantu saya')
            ->call('sendMessage')
            ->assertSet('errorMessage', null)
            ->assertSee('Tolong bantu saya')
            ->assertSee('Ini balasan AI.');
    }

    public function test_chat_panel_shows_error_message_when_groq_fails(): void
    {
        Http::fake([
            'api.groq.com/*' => Http::response([
                'error' => [
                    'message' => 'Internal error',
                ],
            ], 500),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user);

        Livewire::test(ChatPanel::class)
            ->set('prompt', 'cek error')
            ->call('sendMessage')
            ->assertSee('GROQ mengembalikan error server.');
    }
}

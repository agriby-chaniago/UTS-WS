<?php

namespace App\Livewire;

use App\Exceptions\GroqClientException;
use App\Services\GroqClient;
use Livewire\Component;

class ChatPanel extends Component
{
    public string $prompt = '';

    /** @var array<int, array{role: string, content: string}> */
    public array $messages = [];

    public bool $isLoading = false;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->messages[] = [
            'role' => 'assistant',
            'content' => 'Halo! Saya siap bantu. Tulis pertanyaan Anda.',
        ];
    }

    public function sendMessage(GroqClient $groqClient): void
    {
        $this->validate([
            'prompt' => ['required', 'string', 'max:2000'],
        ]);

        $this->errorMessage = null;
        $userPrompt = trim($this->prompt);

        $this->messages[] = [
            'role' => 'user',
            'content' => $userPrompt,
        ];

        $this->prompt = '';
        $this->isLoading = true;

        try {
            $result = $groqClient->chat($this->messagesForGroq());

            $this->messages[] = [
                'role' => 'assistant',
                'content' => $result['content'],
            ];
        } catch (GroqClientException $exception) {
            $this->errorMessage = $exception->getMessage();
        } finally {
            $this->isLoading = false;
        }
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    protected function messagesForGroq(): array
    {
        return collect($this->messages)
            ->filter(fn (array $message): bool => in_array($message['role'], ['user', 'assistant'], true))
            ->take(-12)
            ->values()
            ->all();
    }

    public function render()
    {
        return view('livewire.chat-panel');
    }
}

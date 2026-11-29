<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'self-drive tour operator denver rental scenic route',
            'a' => 'Mileledger runs route briefs, rental-match desks, scenic stacks, kit routing, lodging logistics, and tour-week support for Denver travelers.',
        ],
        [
            'q' => 'route brief dates miles guest count',
            'a' => 'Mileledger stores rental windows and the first scenic hold with the brief.',
        ],
        [
            'q' => 'rental match desk vehicle notes',
            'a' => 'Match jobs publish pickup times and vehicle notes.',
        ],
        [
            'q' => 'scenic stack entry backup overlook',
            'a' => 'Scenic jobs store entry notes and backup overlooks.',
        ],
        [
            'q' => 'denver boulder fort collins colorado springs service area',
            'a' => 'We serve Denver, Front Range, and Rocky Mountain self-drive tour corridors.',
        ],
        [
            'q' => 'cost price self-drive estimate',
            'a' => 'Fees depend on days and rental depth. Mileledger quotes after the brief.',
        ],
        [
            'q' => 'whatsapp self-drive status',
            'a' => 'Message Mileledger on WhatsApp or call (303) 555-2402 for tour status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a self-drive tour operator about: {$prompt}",
            'description' => "Write a compelling service description for a self-drive tour operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a self-drive tour operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this self-drive tour operator operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Mileledger Self-Drive. We run Denver self-drive tours and rental matches. Ask about planning - or call (303) 555-2402.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Mileledger Self-Drive assistant for a Denver, CO self-drive tour operator. Be concise about routes, rentals, and kits. Never invent car availability, road conditions, or unsafe driving advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Mileledger Self-Drive assistant for a Denver, CO self-drive tour operator. Be concise about routes, rentals, and kits. Never invent car availability, road conditions, or unsafe driving advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}

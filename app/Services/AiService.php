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
            'q' => 'allergy clinic denver skin testing',
            'a' => 'Cedarflare books allergy consults and skin testing for Denver and Front Range patients. Call (303) 555-0147 or use the contact form.',
        ],
        [
            'q' => 'immunotherapy shot clinic saturday',
            'a' => 'Shot clinics run weekday windows plus Saturday mornings for buildup and maintenance visits.',
        ],
        [
            'q' => 'food allergy education epinephrine',
            'a' => 'Food allergy education covers labels, cross-contact, and epinephrine readiness drills.',
        ],
        [
            'q' => 'asthma allergy coordination plan',
            'a' => 'We coordinate overlapping asthma and allergy triggers with written flare action plans.',
        ],
        [
            'q' => 'pollen season colorado testing',
            'a' => 'Testing is timed to meaningful exposures so Front Range pollen patterns inform therapy.',
        ],
        [
            'q' => 'cost price allergy consult',
            'a' => 'Consult and testing fees are quoted before panels. Immunotherapy is billed per visit with vial prep tracked.',
        ],
        [
            'q' => 'aurora boulder littleton service area',
            'a' => 'We serve Denver, Aurora, Boulder, Littleton, and nearby Front Range communities.',
        ],
        [
            'q' => 'antihistamine before skin test',
            'a' => 'Some antihistamines must be paused before skin testing — we send prep instructions when you book.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Cedarflare Allergy Clinic. We provide testing and immunotherapy in Denver, CO. Ask about shot clinics or booking — or call (303) 555-0147.';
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
                        'content' => 'You are the Cedarflare Allergy Clinic assistant for a Denver, CO allergy clinic. Be concise about testing, immunotherapy, and scheduling. Never invent diagnoses or drug dosages.',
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
                            ['text' => "You are the Cedarflare Allergy Clinic assistant for a Denver, CO allergy clinic. Be concise about testing, immunotherapy, and scheduling. Never invent diagnoses or drug dosages.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}

<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiClient
{
    /**
     * Deliberately plain Http calls, not the openai-php/client SDK — that
     * package assumes OpenAI's own base URL in places, which fights against
     * being provider-agnostic. A REST call against config('ai.base_url')
     * works identically whether that's OpenAI, Azure OpenAI, or a
     * self-hosted OpenAI-compatible gateway.
     */
    public function chat(array $messages, float $temperature = 0.7, int $maxTokens = 300): string
    {
        // Daily spend cap (global_test.md #1): hard-stop + owner alert.
        $cap = (int) config('ai.daily_cap', 1000);
        if ($cap > 0) {
            $key = 'ai:chat:daily:'.now()->toDateString();
            // Cache::expire() is unavailable on the array store
            // (tests) — get+put with TTL works on every store.
            $count = (int) Cache::get($key, 0) + 1;
            Cache::put($key, $count, now()->endOfDay());
            if ($count > $cap) {
                Log::error('[ALERT] AI daily cap reached', ['cap' => $cap, 'model' => config('ai.model')]);
                throw new \RuntimeException("AI daily cap reached ({$cap}/day). Try again tomorrow.");
            }
        }

        $model = config('ai.model', 'gpt-4o-mini');

        $response = Http::withToken(config('ai.api_key'))
            ->timeout(config('ai.timeout_seconds'))
            ->post(rtrim(config('ai.base_url'), '/').'/chat/completions', [
                'model' => $model,
                'messages' => $messages,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ]);

        if ($response->failed()) {
            throw new \RuntimeException("AI request failed ({$model}): {$response->body()}");
        }

        return trim($response->json('choices.0.message.content') ?? '');
    }
}

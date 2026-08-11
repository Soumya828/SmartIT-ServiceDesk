<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAiClient
{
    public function complete(string $prompt, array $options = []): string
    {
        $response = Http::timeout(config('openai.timeout', 30))
            ->withHeaders([
                'Authorization' => 'Bearer ' . config('openai.api_key'),
                'Content-Type' => 'application/json',
            ])
            ->post('https://api.openai.com/v1/responses', array_merge([
                'model' => config('openai.model', 'gpt-4.1-mini'),
                'input' => $prompt,
                'max_tokens' => 250,
            ], $options));

        if (! $response->successful()) {
            Log::error('OpenAI request failed', ['status' => $response->status(), 'body' => $response->body()]);
            return 'AI assistant currently unavailable.';
        }

        $result = $response->json();
        return data_get($result, 'output.0.content.0.text', data_get($result, 'output.0.content.0', 'No AI response.'));
    }
}

<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    protected string $apiKey;

    protected string $model;

    protected string $url;

    protected int $maxTokens;

    protected float $temperature;

    public function __construct()
    {
        $this->apiKey = config('ai.groq.api_key');
        $this->model = config('ai.groq.model');
        $this->url = config('ai.groq.url');
        $this->maxTokens = config('ai.groq.max_tokens');
        $this->temperature = config('ai.groq.temperature');
    }

    public function chat(array $messages, ?array $options = []): array
    {
        $payload = array_merge([
            'model' => $this->model,
            'messages' => $messages,
            'max_tokens' => $options['max_tokens'] ?? $this->maxTokens,
            'temperature' => $options['temperature'] ?? $this->temperature,
            'response_format' => ['type' => 'json_object'],
        ], $options);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$this->apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($this->url, $payload);

        if ($response->failed()) {
            $status = $response->status();
            $body = $response->body();

            Log::error('Groq API error', [
                'status' => $status,
                'body' => $body,
            ]);

            if ($status === 429) {
                throw new \RuntimeException('AI service is currently rate limited. Please try again in a moment.');
            }

            if ($status === 401) {
                throw new \RuntimeException('AI service authentication failed. Please check your API key.');
            }

            throw new \RuntimeException('AI service request failed: '.($response->json('error.message') ?? 'Unknown error'));
        }

        $data = $response->json();

        if (! isset($data['choices'][0]['message']['content'])) {
            throw new \RuntimeException('Invalid response from AI service.');
        }

        return $data;
    }
}

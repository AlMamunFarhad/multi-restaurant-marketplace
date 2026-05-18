<?php

namespace Modules\SmartChatCommerce\App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected $provider;
    protected $config;
    protected $timeout;

    /**
     * Analyze message using the configured AI providers with cascading fallback.
     */
    public function analyzeMessage(string $userMessage)
    {
        $primaryProvider = config('smartchatcommerce.ai.provider', 'openai');
        $sequence = config('smartchatcommerce.ai.fallback_sequence', [$primaryProvider]);
        
        // Ensure primary provider is first in sequence if not already
        if (($key = array_search($primaryProvider, $sequence)) !== false) {
            unset($sequence[$key]);
        }
        array_unshift($sequence, $primaryProvider);

        foreach ($sequence as $provider) {
            $config = config("smartchatcommerce.providers.{$provider}");
            
            if (empty($config['key'])) {
                continue;
            }

            try {
                $systemPrompt = 'You are a smart food ordering assistant. You MUST return ONLY a valid JSON object. 
                No thinking or extra text.
                Format: {"intent": "search", "keywords": "burger", "message": "I found burgers!"}. 
                If it is a greeting, return {"intent": "greeting", "message": "Hello!"}.';

                $response = null;
                if ($provider === 'claude') {
                    $response = $this->callClaude($config, $systemPrompt, $userMessage);
                } else {
                    $response = $this->callOpenAICompatible($config, $provider, $systemPrompt, $userMessage);
                }

                if ($response) {
                    return $response;
                }

                Log::warning("AI Provider {$provider} failed, trying next in sequence...");

            } catch (\Exception $e) {
                Log::error("AI Integration Failed ({$provider}): " . $e->getMessage());
                continue;
            }
        }

        return null;
    }

    /**
     * Call OpenAI-compatible APIs (OpenAI, Gemini, DeepSeek).
     */
    protected function callOpenAICompatible($config, $provider, $systemPrompt, $userMessage)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $config['key'],
            'Content-Type' => 'application/json',
        ])->timeout($this->timeout)
        ->post($config['url'], [
            'model' => $config['model'],
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userMessage]
            ],
            'response_format' => ['type' => 'json_object']
        ]);

        if ($response->successful()) {
            return $response->json()['choices'][0]['message']['content'];
        }

        Log::error("AI Provider Error ({$provider}): " . $response->body());
        return null;
    }

    /**
     * Call Anthropic Claude API.
     */
    protected function callClaude($config, $systemPrompt, $userMessage)
    {
        $response = Http::withHeaders([
            'x-api-key' => $config['key'],
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])->timeout($this->timeout)
        ->post($config['url'], [
            'model' => $config['model'],
            'system' => $systemPrompt,
            'messages' => [
                ['role' => 'user', 'content' => $userMessage]
            ],
            'max_tokens' => 1000
        ]);

        if ($response->successful()) {
            return $response->json()['content'][0]['text'];
        }

        Log::error("Claude Provider Error: " . $response->body());
        return null;
    }
}

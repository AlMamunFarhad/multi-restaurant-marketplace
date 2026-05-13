<?php

namespace Modules\SmartChatCommerce\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected $timeout = 30;

    /**
     * Analyze message using the configured AI providers.
     */
    public function analyzeMessage(string $userMessage, array $conversationState = [])
    {
        $primaryProvider = config('smartchatcommerce.ai.provider', 'openai');
        $sequence = config('smartchatcommerce.ai.fallback_sequence', [$primaryProvider]);
        
        // Ensure primary provider is first
        if (($key = array_search($primaryProvider, $sequence)) !== false) {
            unset($sequence[$key]);
        }
        array_unshift($sequence, $primaryProvider);

        $systemPrompt = $this->getSystemPrompt($conversationState);

        foreach ($sequence as $provider) {
            $config = config("smartchatcommerce.providers.{$provider}");
            
            if (empty($config['key'])) {
                continue;
            }

            try {
                $response = null;
                if ($provider === 'claude') {
                    $response = $this->callClaude($config, $systemPrompt, $userMessage);
                } else {
                    $response = $this->callOpenAICompatible($config, $provider, $systemPrompt, $userMessage);
                }

                if ($response) {
                    return $response;
                }

            } catch (\Exception $e) {
                Log::error("AI Integration Failed ({$provider}): " . $e->getMessage());
                continue;
            }
        }

        return null;
    }

    protected function getSystemPrompt(array $state): string
    {
        $currentStep = $state['step'] ?? 'IDLE';
        $context = json_encode($state['context'] ?? []);

        return "You are 'SmartChat', a premium AI food ordering assistant.
        Current Conversation Step: {$currentStep}
        Current Context: {$context}

        CRITICAL RULES:
        1. LANGUAGE: If the user speaks Bengali, you MUST respond in Bengali (Bengali script). If English, respond in English.
        2. FORMAT: Return ONLY a valid JSON object. No markdown, no thinking.
        3. ACCURACY: Detect product names, quantities, sizes, and addons accurately.

        INTENTS & ACTIONS:
        - SEARCH_PRODUCT: User wants food. Data: { \"keywords\": \"...\" }
        - SEARCH_RESTAURANT: User wants a specific place. Data: { \"keywords\": \"...\" }
        - ADD_TO_CART: User wants to add a specific product. Data: { \"product\": \"...\", \"size\": \"...\", \"addons\": [\"...\"], \"quantity\": 1 }
        - SELECT_SIZE: User picked a size. Data: { \"size\": \"...\" }
        - SELECT_ADDON: User picked addons. Data: { \"addons\": [\"...\", \"...\"] }
        - UPDATE_QUANTITY: User said how many. Data: { \"quantity\": 2 }
        - VIEW_CART: User wants to see items/total.
        - START_CHECKOUT: User is ready to buy.
        - PROVIDE_BILLING: User giving Name, Phone, or Address.
        - CONFIRM_ORDER: Final confirmation.
        - GREETING: Hello/Hi.

        JSON STRUCTURE:
        {
            \"intent\": \"INTENT_NAME\",
            \"data\": { ... },
            \"message\": \"Friendly response in user's language acknowledging their input.\"
        }";
    }

    protected function callOpenAICompatible($config, $provider, $systemPrompt, $userMessage)
    {
        $payload = [
            'model' => $config['model'],
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userMessage]
            ]
        ];

        // Special handling for Gemini OpenAI compatible endpoint if needed
        $url = $config['url'];
        if ($provider === 'gemini') {
            $url = $url . "?key=" . $config['key'];
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $config['key'],
            'Content-Type' => 'application/json',
        ])->timeout($this->timeout)
        ->post($url, $payload);

        if ($response->successful()) {
            $content = $response->json()['choices'][0]['message']['content'];
            Log::info("AI Provider ({$provider}) Response: " . $content);
            return $content;
        }

        Log::error("AI Provider Error ({$provider}): " . $response->body());
        
        // If Gemini OpenAI-compatible fails, try native Gemini API
        if ($provider === 'gemini') {
            return $this->callGeminiNative($config, $systemPrompt, $userMessage);
        }

        return null;
    }

    protected function callGeminiNative($config, $systemPrompt, $userMessage)
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$config['model']}:generateContent?key={$config['key']}";
        
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->timeout($this->timeout)
        ->post($url, [
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $systemPrompt . "\n\nUser Message: " . $userMessage]]]
            ]
        ]);

        if ($response->successful()) {
            $content = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';
            Log::info("AI Provider (gemini-native) Response: " . $content);
            return $content;
        }

        Log::error("AI Provider Error (gemini-native): " . $response->body());
        return null;
    }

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

        return null;
    }
}

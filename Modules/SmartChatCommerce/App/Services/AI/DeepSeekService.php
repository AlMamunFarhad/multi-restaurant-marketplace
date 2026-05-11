<?php

namespace Modules\SmartChatCommerce\App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeepSeekService
{
    protected $apiKey;
    protected $apiUrl;
    protected $timeout;

    public function __construct()
    {
        $this->apiKey = config('smartchatcommerce.deepseek.api_key');
        $this->apiUrl = config('smartchatcommerce.deepseek.api_url');
        $this->timeout = config('smartchatcommerce.ai.timeout', 10);
    }

    /**
     * Send message to DeepSeek and get structured response.
     */
    public function analyzeMessage(string $userMessage)
    {
        if (empty($this->apiKey)) {
            Log::warning('DeepSeek API Key is missing.');
            return null;
        }

        // For Hugging Face Serverless, we use the model-specific URL
        $modelId = 'deepseek-ai/DeepSeek-R1-Distill-Llama-70B';
        $endpoint = "https://api-inference.huggingface.co/models/{$modelId}/v1/chat/completions";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout($this->timeout)
            ->post($endpoint, [
                'model' => $modelId,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a smart food ordering assistant. You MUST return ONLY a valid JSON object. 
                        Do not include any thinking or extra text outside the JSON.
                        Format: {"intent": "search", "keywords": "burger, spicy", "message": "I found some spicy burgers for you!"}. 
                        If it is just a greeting, return {"intent": "greeting", "message": "Hello! How can I help you today?"}.'
                    ],
                    ['role' => 'user', 'content' => $userMessage]
                ]
            ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                
                // Clean up any markdown code blocks or thinking tags if present
                $content = preg_replace('/<think>.*?<\/think>/s', '', $content);
                $content = preg_replace('/```json\s*(.*?)\s*```/s', '$1', $content);
                $content = preg_replace('/```\s*(.*?)\s*```/s', '$1', $content);
                
                return trim($content);
            }

            Log::error('DeepSeek API Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('DeepSeek Connection Failed: ' . $e->getMessage());
            return null;
        }
    }
}

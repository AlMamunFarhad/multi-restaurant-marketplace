<?php

use Modules\SmartChatCommerce\App\Services\AI\AIService;
use Illuminate\Support\Facades\Log;

class MessageAnalyzerService
{
    protected $searchService;
    protected $aiService;

    public function __construct(ProductSearchService $searchService, AIService $aiService)
    {
        $this->searchService = $searchService;
        $this->aiService = $aiService;
    }

    /**
     * Analyze message and return a response payload.
     *
     * @param string $message
     * @return array
     */
    public function analyze(string $message)
    {
        $aiEnabled = config('smartchatcommerce.ai.enabled', false);
        
        if ($aiEnabled) {
            $aiResponse = $this->aiService->analyzeMessage($message);
            
            if ($aiResponse) {
                $data = json_decode($aiResponse, true);
                
                if (isset($data['intent']) && $data['intent'] === 'search') {
                    $keywords = $data['keywords'] ?? $message;
                    $products = $this->searchService->search($keywords);
                    
                    if ($products->count() > 0) {
                        return [
                            'type' => 'product_list',
                            'data' => $products->map(fn($p) => $this->searchService->formatForChat($p)),
                            'message' => $data['message'] ?? "I found these for you:"
                        ];
                    }
                } elseif (isset($data['intent']) && $data['intent'] === 'greeting') {
                    return [
                        'type' => 'text',
                        'message' => $data['message']
                    ];
                }
            }
            
            Log::info('DeepSeek failed or returned no results. Falling back to manual search.');
        }

        // --- FALLBACK TO MANUAL SEARCH ---
        $message = strtolower($message);
        $products = $this->searchService->search($message);

        if ($products->count() > 0) {
            return [
                'type' => 'product_list',
                'data' => $products->map(fn($p) => $this->searchService->formatForChat($p)),
                'message' => "I found some products matching '{$message}':"
            ];
        }

        return [
            'type' => 'text',
            'message' => "I'm sorry, I couldn't find any products matching '{$message}'. Try searching for something else like 'burger' or 'pizza'."
        ];
    }
}

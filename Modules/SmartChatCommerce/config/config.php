<?php

return [
    'name' => 'SmartChatCommerce',

    /*
    |--------------------------------------------------------------------------
    | AI Configuration
    |--------------------------------------------------------------------------
    | ai_provider: openai, gemini, claude, deepseek
    */
    'ai' => [
        'enabled' => env('AI_ENABLED', true),
        'provider' => env('AI_PROVIDER', 'openai'),
        'fallback_sequence' => ['openai', 'gemini', 'deepseek', 'claude'], // Priority order
        'timeout' => env('AI_TIMEOUT', 10),
        'fallback_enabled' => true,
        'logging_enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Providers Keys
    |--------------------------------------------------------------------------
    */
    'providers' => [
        'openai' => [
            'key' => env('OPENAI_API_KEY', ''),
            'model' => env('OPENAI_MODEL', 'gpt-3.5-turbo'),
            'url' => 'https://api.openai.com/v1/chat/completions',
        ],
        'gemini' => [
            'key' => env('GEMINI_API_KEY', ''),
            'model' => env('GEMINI_MODEL', 'gemini-1.5-flash'),
            'url' => 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions',
        ],
        'claude' => [
            'key' => env('CLAUDE_API_KEY', ''),
            'model' => env('CLAUDE_MODEL', 'claude-3-haiku-20240307'),
            'url' => 'https://api.anthropic.com/v1/messages',
        ],
        'deepseek' => [
            'key' => env('DEEPSEEK_API_KEY', ''),
            'model' => env('DEEPSEEK_MODEL', 'deepseek-chat'),
            'url' => 'https://api.deepseek.com/v1/chat/completions',
        ],
        'huggingface' => [
            'key' => env('HUGGINGFACE_API_KEY', ''),
            'model' => env('HUGGINGFACE_MODEL', 'deepseek-ai/DeepSeek-R1-Distill-Qwen-32B'),
            'url' => 'https://api-inference.huggingface.co/v1/chat/completions',
        ],
    ],
];

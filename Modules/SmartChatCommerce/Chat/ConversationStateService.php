<?php

namespace Modules\SmartChatCommerce\Chat;

use Illuminate\Support\Facades\Cache;

class ConversationStateService
{
    protected $prefix = 'smart_chat_state_';

    /**
     * Get the state for a specific conversation.
     */
    public function getState(int $conversationId): array
    {
        return Cache::get($this->prefix . $conversationId, [
            'step' => 'IDLE',
            'context' => [],
            'cart' => [],
            'history' => []
        ]);
    }

    /**
     * Update the state for a specific conversation.
     */
    public function updateState(int $conversationId, array $data): void
    {
        $currentState = $this->getState($conversationId);
        $newState = array_merge($currentState, $data);
        Cache::put($this->prefix . $conversationId, $newState, now()->addHours(24));
    }

    /**
     * Clear the state.
     */
    public function clearState(int $conversationId): void
    {
        Cache::forget($this->prefix . $conversationId);
    }

    /**
     * Set specific context data.
     */
    public function setContext(int $conversationId, string $key, $value): void
    {
        $state = $this->getState($conversationId);
        $state['context'][$key] = $value;
        $this->updateState($conversationId, $state);
    }

    /**
     * Get specific context data.
     */
    public function getContext(int $conversationId, string $key, $default = null)
    {
        $state = $this->getState($conversationId);
        return $state['context'][$key] ?? $default;
    }
}

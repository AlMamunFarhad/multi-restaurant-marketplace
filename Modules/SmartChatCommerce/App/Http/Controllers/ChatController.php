<?php

namespace Modules\SmartChatCommerce\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\SmartChatCommerce\App\Models\Conversation;
use Modules\SmartChatCommerce\App\Models\Message;
use Modules\SmartChatCommerce\Chat\MessageAnalyzerService;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    protected $analyzerService;

    public function __construct(MessageAnalyzerService $analyzerService)
    {
        $this->analyzerService = $analyzerService;
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'metadata' => 'nullable|array',
        ]);

        $user = Auth::user();
        $userId = $user ? $user->id : null;
        
        // Find or create active conversation
        $conversation = Conversation::firstOrCreate(
            ['user_id' => $userId, 'status' => 'active'],
            ['restaurant_id' => $request->restaurant_id]
        );

        // Store user message
        $userMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'sender_id' => $userId,
            'message' => $request->message,
            'type' => 'text',
            'metadata' => $request->metadata,
        ]);

        // Analyze message with conversation context
        $analysisResult = $this->analyzerService->analyze($request->message, $conversation->id, $request->metadata);

        // Store system response
        $systemMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'system',
            'message' => $analysisResult['message'] ?? '',
            'type' => $analysisResult['type'],
            'metadata' => $analysisResult['data'] ?? null,
        ]);

        // Update last message
        $conversation->update(['last_message_id' => $systemMessage->id]);

        return response()->json([
            'user_message' => $userMessage,
            'system_message' => $systemMessage,
        ]);
    }

    public function getHistory()
    {
        $user = Auth::user();
        $userId = $user ? $user->id : null;

        $conversation = Conversation::where('user_id', $userId)
            ->where('status', 'active')
            ->with(['messages' => function($query) {
                $query->orderBy('created_at', 'asc');
            }])
            ->first();

        if (!$conversation) {
            return response()->json(['messages' => []]);
        }

        return response()->json([
            'messages' => $conversation->messages,
        ]);
    }
}

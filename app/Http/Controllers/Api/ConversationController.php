<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index()
    {
        $conversations = auth()->user()->conversations()
            ->with(['users', 'lastMessage.sender'])
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('lu', false)->where('sender_id', '!=', auth()->id());
            }])
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json(['conversations' => $conversations]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'nullable|string',
            'type' => 'nullable|in:privé,groupe',
            'user_ids' => 'required|array',
        ]);

        $userIds = array_merge([auth()->id()], $validated['user_ids']);

        $conversation = Conversation::create([
            'titre' => $validated['titre'] ?? null,
            'type' => $validated['type'] ?? 'privé',
        ]);

        $conversation->users()->attach($userIds);

        return response()->json([
            'message' => 'Conversation created',
            'conversation' => $conversation->load('users'),
        ], 201);
    }

    public function show(Conversation $conversation)
    {
        return response()->json(['conversation' => $conversation->load(['users', 'messages.sender'])]);
    }

    public function destroy(Conversation $conversation)
    {
        $conversation->delete();
        return response()->json(['message' => 'Conversation deleted']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Actions\Chat\RespondToUser;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function store(Request $request)
{
    $validated = $request->validate([
        'prompt' => 'required|string',
        'conversation_id' => 'required'
    ]);

   
    $conversation = \App\Models\Conversation::where('id', $validated['conversation_id'])->first();

    if (!$conversation) {
        return response()->json(['error' => 'Conversation not found'], 404);
    }

    $responder = app(\App\Actions\Chat\RespondToUser::class);
    $responder->execute($conversation, $validated['prompt']);

    return response()->json(['status' => 'completed']);
}
}
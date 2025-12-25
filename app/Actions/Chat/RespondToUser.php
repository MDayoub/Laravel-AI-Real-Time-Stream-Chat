<?php
namespace App\Actions\Chat;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\AI\OllamaService;
use App\Events\MessageTokenGenerated;

class RespondToUser
{
    public function __construct(protected OllamaService $ai) {}

    public function execute(Conversation $conversation, string $userPrompt)
{


    session_write_close();

    if ($conversation instanceof \Illuminate\Support\Collection) {
        $conversation = $conversation->first();
    }
    $conversation->messages()->create([
        'role' => 'user',
        'content' => $userPrompt
    ]);

    $fullResponse = "";

    foreach ($this->ai->streamChat($userPrompt) as $token) {
        $fullResponse .= $token;
        
        
        broadcast(new MessageTokenGenerated($conversation->id, $token));

        if (ob_get_level() > 0) ob_flush();
        flush();
    }

    $conversation->messages()->create([
        'role' => 'assistant',
        'content' => $fullResponse
    ]);
    
    return $fullResponse;
}
}
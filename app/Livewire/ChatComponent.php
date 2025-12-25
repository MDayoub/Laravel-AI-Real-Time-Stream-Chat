<?php

namespace App\Livewire;

use App\Models\Conversation;
use Livewire\Component;

class ChatComponent extends Component
{
    public $conversationId;
    public $messages = [];
    public $prompt = '';

    public function mount($id = null)
    {
        if ($id) {
            $conversation = Conversation::findOrFail($id);
        } else {
            $conversation = Conversation::latest()->first() ?? Conversation::create(['title' => 'محادثة جديدة']);
        }

        $this->conversationId = $conversation->id;
        $this->loadMessages();
    }

    public function loadMessages()
    {
        $conversation = Conversation::find($this->conversationId);
        if ($conversation) {
            $this->messages = $conversation->messages()
                                ->orderBy('created_at', 'asc')
                                ->get()
                                ->toArray();
        }
    }

    public function sendMessageToUi($content)
    {
        $this->messages[] = ['role' => 'user', 'content' => $content];
    }

    public function refreshMessages()
    {
        $this->loadMessages();
    }

    public function render()
    {
        return view('livewire.chat-component');
    }
}
<div x-data="chatHandler(@entangle('conversationId'))" 
     x-init="initEcho()" 
     class="flex flex-col bg-white border rounded-xl shadow-lg relative" 
     style="height: 600px;">

    <style>
        [x-cloak] { display: none !important; }
        #chat-box { scroll-behavior: smooth; }
        
        .typing-cursor::after {
            content: "|";
            animation: blink 1s infinite;
        }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    </style>

    <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50 rounded-t-xl" id="chat-box">
        @foreach($messages as $message)
            <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[80%] p-3 rounded-2xl {{ $message['role'] === 'user' ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-white border text-gray-800 rounded-tl-none shadow-sm' }}">
                    <span class="block text-xs mb-1 opacity-75 font-bold">{{ $message['role'] === 'user' ? 'أنت' : 'Gemma AI' }}</span>
                    <div class="whitespace-pre-wrap text-sm leading-relaxed">{{ $message['content'] }}</div>
                </div>
            </div>
        @endforeach

        <div x-show="isStreaming" x-cloak class="flex justify-start">
            <div class="max-w-[80%] p-3 rounded-2xl bg-white border border-blue-200 text-gray-800 rounded-tl-none shadow-sm">
                <span class="block text-xs mb-1 text-blue-600 font-bold">Gemma AI يكتب الآن...</span>
                <div id="streaming-content" class="whitespace-pre-wrap text-sm leading-relaxed text-gray-700 typing-cursor"></div>
            </div>
        </div>
    </div>

    <div class="p-4 border-t bg-white rounded-b-xl">
        <div class="flex gap-2">
            <input type="text" 
                   x-model="userInput" 
                   @keydown.enter="sendPrompt()" 
                   :disabled="isStreaming"
                   class="flex-1 border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50" 
                   placeholder="اكتب رسالتك هنا...">
            
            <button @click="sendPrompt()" 
                    :disabled="isStreaming || userInput.trim() === ''"
                    class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white px-6 py-2 rounded-full transition-all flex items-center shadow-md">
                <span x-show="!isStreaming">إرسال</span>
                <span x-show="isStreaming" class="flex gap-1">
                    <span class="animate-bounce">.</span>
                    <span class="animate-bounce [animation-delay:0.2s]">.</span>
                    <span class="animate-bounce [animation-delay:0.4s]">.</span>
                </span>
            </button>
        </div>
    </div>

    <script>
        function chatHandler(conversationId) {
            return {
                userInput: '',
                isStreaming: false,
                
                initEcho() {
                    const startListening = () => {
                        if (window.Echo) {
                            console.log("✅ Echo Listening...");
                            
                            window.Echo.channel('chat.test')
                                .listen('.MessageTokenGenerated', (e) => {
                                    this.isStreaming = true;
                                    const contentArea = document.getElementById('streaming-content');
                                    if (contentArea) {
                                        contentArea.innerHTML += e.token;
                                        this.scrollToBottom();
                                    }
                                });
                        } else {
                            setTimeout(startListening, 500); 
                        }
                    };
                    startListening();
                },

                async sendPrompt() {
                    if (this.userInput.trim() === '' || this.isStreaming) return;
                    
                    const text = this.userInput;
                    this.userInput = '';
                    
                    
                    const contentArea = document.getElementById('streaming-content');
                    if(contentArea) contentArea.innerHTML = '';

                    
                    await @this.sendMessageToUi(text);
                    this.scrollToBottom();

                    try {
                       
                        await axios.post('/chat/send', {
                            prompt: text,
                            conversation_id: conversationId
                        });

                        
                        this.isStreaming = false;

                        
                        await @this.refreshMessages(); 
                        
                        
                        if(contentArea) contentArea.innerHTML = '';
                        this.scrollToBottom();

                    } catch (error) {
                        console.error("❌ Error:", error);
                        this.isStreaming = false;
                    }
                },

                scrollToBottom() {
                    const chatBox = document.getElementById('chat-box');
                    setTimeout(() => {
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }, 50);
                }
            }
        }
    </script>
</div>
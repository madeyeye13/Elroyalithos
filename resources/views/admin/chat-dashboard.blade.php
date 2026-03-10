{{-- resources/views/admin/chat-dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ElRoyalithos - Chat Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        .brand-purple { color: #a22a72; }
        .bg-brand-purple { background-color: #a22a72; }
        .border-brand-purple { border-color: #a22a72; }
        .brand-red { color: #e31f21; }
        .bg-brand-red { background-color: #e31f21; }
        .hover\:text-brand-purple:hover { color: #a22a72; }
        .hover\:bg-brand-purple:hover { background-color: #a22a72; }
        .bg-gradient-brand { background: linear-gradient(to right, #a22a72, #e31f21); }
        .hover\:bg-gradient-brand-reverse:hover { background: linear-gradient(to right, #e31f21, #a22a72); }
        .text-gradient-brand { 
            background: linear-gradient(to right, #a22a72, #e31f21); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
            background-clip: text; 
        }
        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        
        .chat-messages::-webkit-scrollbar {
            width: 4px;
        }
        
        .chat-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 2px;
        }
        
        .chat-messages::-webkit-scrollbar-thumb {
            background: #a22a72;
            border-radius: 2px;
        }
        
        .notification-pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .conversation-active {
            background-color: #f3f4f6;
            border-left-color: #a22a72 !important;
        }

        .conversation-ended {
            opacity: 0.6;
            background-color: #f9fafb;
        }

        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        /* Mobile First - Default styles */
        .dashboard-container {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 4rem);
        }

        .conversations-panel {
            height: 40vh;
            min-height: 300px;
        }

        .chat-panel {
            height: 60vh;
            min-height: 400px;
            display: flex;
            flex-direction: column;
        }

        /* Tablet - 728px breakpoint */
        @media (min-width: 728px) {
            .dashboard-container {
                flex-direction: row;
                height: calc(100vh - 4rem);
            }
            
            .conversations-panel {
                width: 40%;
                height: 100%;
                min-height: auto;
                border-right: 1px solid #e5e7eb;
            }
            
            .chat-panel {
                width: 60%;
                height: 100%;
                min-height: auto;
            }

            .header-title {
                font-size: 1.875rem;
            }

            .conversation-item {
                padding: 1rem;
            }
        }

        /* Desktop - 1024px breakpoint */
        @media (min-width: 1024px) {
            .conversations-panel {
                width: 33.333333%;
            }
            
            .chat-panel {
                width: 66.666667%;
            }

            .header-title {
                font-size: 2rem;
            }

            .conversation-item {
                padding: 1.25rem;
            }

            .chat-messages {
                padding: 1.5rem;
            }
        }

        /* Responsive conversation list */
        @media (max-width: 727px) {
            .conversation-item {
                padding: 0.75rem;
            }
            
            .conversation-item h3 {
                font-size: 0.875rem;
            }
            
            .conversation-item p {
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-inter">
    
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="header-title font-playfair font-bold text-gradient-brand">ElRoyalithos</h1>
                    <span class="ml-2 sm:ml-4 text-gray-500 text-sm sm:text-base">Chat Dashboard</span>
                </div>
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                        <span class="text-sm text-gray-600 hidden sm:inline">{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-700 p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-full mx-auto h-full">
        <div class="dashboard-container">
            
            <!-- Conversations List -->
            <div class="conversations-panel bg-white shadow overflow-hidden">
                <div class="bg-gradient-brand text-white p-3 sm:p-4">
                    <h2 class="text-base sm:text-lg font-semibold">Active Conversations</h2>
                    <p class="text-xs sm:text-sm opacity-90"><span id="conversationCount">{{ $conversations->count() }}</span> active chats</p>
                </div>
                
                <div id="conversationsList" class="divide-y divide-gray-200 h-full overflow-y-auto">
                    @forelse($conversations as $conversation)
                        <div class="conversation-item hover:bg-gray-50 cursor-pointer border-l-4 {{ $conversation->has_unread_user_messages ? 'border-brand-red bg-red-50' : 'border-transparent' }} {{ $conversation->status === 'ended' ? 'conversation-ended' : '' }}" 
                             data-conversation-id="{{ $conversation->id }}"
                             data-conversation-status="{{ $conversation->status ?? 'active' }}"
                             onclick="loadConversation({{ $conversation->id }})">
                            <div class="flex justify-between items-start">
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-medium text-gray-900 truncate">
                                        {{ $conversation->user_name ?: 'Guest User' }}
                                        @if($conversation->has_unread_user_messages && $conversation->status !== 'ended')
                                            <span class="inline-block w-2 h-2 bg-brand-red rounded-full ml-2 notification-pulse unread-indicator"></span>
                                        @endif
                                        @if($conversation->status === 'ended')
                                            <span class="inline-block ml-2 px-2 py-1 text-xs bg-gray-200 text-gray-600 rounded">Ended</span>
                                        @endif
                                    </h3>
                                    <p class="text-xs sm:text-sm text-gray-600 truncate">{{ $conversation->user_email ?: 'No email provided' }}</p>
                                    @if($conversation->latestMessage)
                                        <p class="text-xs sm:text-sm text-gray-500 mt-1 truncate latest-message">
                                            {{ Str::limit($conversation->latestMessage->message, 40) }}
                                        </p>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-400 last-message-time flex-shrink-0 ml-2">
                                    {{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : 'No messages' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 sm:p-8 text-center text-gray-500">
                            <svg class="mx-auto h-8 sm:h-12 w-8 sm:w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="mt-2 text-sm">No active conversations</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Chat Area -->
            <div class="chat-panel bg-white shadow overflow-hidden">
                <div id="chatHeader" class="bg-gray-50 border-b p-3 sm:p-4 hidden">
                    <div class="flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <h3 id="chatUserName" class="font-semibold text-gray-900 truncate"></h3>
                            <p id="chatUserEmail" class="text-sm text-gray-600 truncate"></p>
                        </div>
                        <div class="flex items-center space-x-2 sm:space-x-4 flex-shrink-0">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                <span class="text-sm text-gray-600 hidden sm:inline">Online</span>
                            </div>
                            <button id="endChatBtn" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition-colors">
                                End Chat
                            </button>
                        </div>
                    </div>
                </div>

                <div id="chatMessages" class="flex-1 p-3 sm:p-4 overflow-y-auto chat-messages bg-gray-50">
                    <div class="text-center text-gray-500 py-8 sm:py-12">
                        <svg class="mx-auto h-8 sm:h-12 w-8 sm:w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-4l-4 4z"></path>
                        </svg>
                        <p class="mt-2 text-sm">Select a conversation to start chatting</p>
                    </div>
                </div>

                <div id="chatInput" class="border-t p-3 sm:p-4 hidden">
                    <div class="flex space-x-2">
                        <input type="text" id="replyInput" placeholder="Type your reply..." 
                               class="flex-1 px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-brand-purple text-sm"
                               maxlength="1000">
                        <button id="sendReply" class="bg-gradient-brand hover:bg-gradient-brand-reverse text-white px-4 sm:px-6 py-2 rounded-lg transition-all duration-200 text-sm">
                            <span class="send-text">Send</span>
                            <span class="send-loading hidden">Sending...</span>
                        </button>
                    </div>
                </div>

                <div id="chatEnded" class="border-t p-3 sm:p-4 hidden bg-gray-100">
                    <div class="text-center text-gray-600">
                        <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                        </svg>
                        <p class="text-sm">This conversation has been ended</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Chat Confirmation Modal -->
    <div id="endChatModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-overlay absolute inset-0"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 relative z-10">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">End Chat Conversation</h3>
                    <p class="text-gray-600 mb-6">Are you sure you want to end this chat? This action cannot be undone and the user will be notified.</p>
                    <div class="flex justify-end space-x-3">
                        <button id="cancelEndChat" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button id="confirmEndChat" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                            End Chat
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Sound -->
    <audio id="notificationSound" preload="auto">
        <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmEcBj+a2/LDciUFMon=" type="audio/wav">
    </audio>


    <!-----------SCRIPT FOR ADMIN--------->


    <script>
        let currentConversationId = null;
        let currentConversationStatus = 'active';
        let pusher = null;
        let adminChannel = null;
        let isLoading = false;

        // Initialize Pusher
        function initializePusher() {
    try {
        console.log('Admin: Initializing Pusher connection');
        
        pusher = new Pusher('e9967c181ece0b3c3f3d', {
            cluster: 'mt1',
        });

        // Subscribe to admin channel
        const channelName = 'admin-chat';
        console.log('Admin: Subscribing to channel:', channelName);
        
        adminChannel = pusher.subscribe(channelName);
        
        // Add subscription handlers
        adminChannel.bind('pusher:subscription_succeeded', () => {
            console.log('Admin: Successfully subscribed to channel:', channelName);
        });

        adminChannel.bind('pusher:subscription_error', (error) => {
            console.error('Admin: Failed to subscribe to channel:', channelName, error);
        });

        // Bind to new message events from users
        adminChannel.bind('new-message', function(data) {
            console.log('Admin: Received new-message event:', data);
            console.log('Admin: Message data:', data.message);
            console.log('Admin: Conversation data:', data.conversation);
            handleNewMessage(data);
        });

        // Bind to chat ended events
        adminChannel.bind('chat-ended', function(data) {
            console.log('Admin: Received chat-ended event:', data);
            handleChatEnded(data);
        });

        // Handle connection state
        pusher.connection.bind('connected', function() {
            console.log('Admin: Pusher connected successfully');
            console.log('Admin: Socket ID:', pusher.connection.socket_id);
        });

        pusher.connection.bind('disconnected', function() {
            console.log('Admin: Pusher disconnected');
        });

        pusher.connection.bind('error', function(err) {
            console.error('Admin: Pusher connection error:', err);
        });

        // Debug: Log all events on the admin channel
        adminChannel.bind_global((eventName, data) => {
            console.log('Admin: Channel event received:', eventName, data);
        });

    } catch (error) {
        console.error('Admin: Pusher initialization failed:', error);
    }
}

        // Handle new message from user
        function handleNewMessage(data) {
            try {
                // Only process if conversation is not ended
                if (data.conversation.status === 'ended') return;

                // Play notification sound
                const audio = document.getElementById('notificationSound');
                audio.play().catch(e => console.log('Audio play failed'));

                // Update conversation list
                updateConversationInList(data.conversation, data.message);

                // If this is the current conversation, add the message
                if (currentConversationId === data.conversation.id) {
                    addMessageToChat(data.message);
                }

                // Show browser notification if supported
                if (Notification.permission === 'granted') {
                    new Notification('New message from ' + (data.conversation.user_name || 'Guest'), {
                        body: data.message.message.substring(0, 100),
                        icon: '/favicon.ico'
                    });
                }
            } catch (error) {
                console.error('Error handling new message:', error);
            }
        }

        // Handle chat ended event
        function handleChatEnded(data) {
            try {
                // Update conversation status in list
                const conversationElement = document.querySelector(`[data-conversation-id="${data.conversation_id}"]`);
                if (conversationElement) {
                    conversationElement.classList.add('conversation-ended');
                    conversationElement.setAttribute('data-conversation-status', 'ended');
                    
                    const nameElement = conversationElement.querySelector('h3');
                    if (nameElement && !nameElement.querySelector('.status-badge')) {
                        const badge = document.createElement('span');
                        badge.className = 'inline-block ml-2 px-2 py-1 text-xs bg-gray-200 text-gray-600 rounded status-badge';
                        badge.textContent = 'Ended';
                        nameElement.appendChild(badge);
                    }
                }

                // If this is the current conversation, update UI
                if (currentConversationId === data.conversation_id) {
                    currentConversationStatus = 'ended';
                    document.getElementById('chatInput').classList.add('hidden');
                    document.getElementById('chatEnded').classList.remove('hidden');
                    document.getElementById('endChatBtn').classList.add('hidden');
                }
            } catch (error) {
                console.error('Error handling chat ended:', error);
            }
        }

        // Load conversation
        async function loadConversation(conversationId) {
            if (isLoading || currentConversationId === conversationId) return;
            
            isLoading = true;
            currentConversationId = conversationId;
            
            // Update active conversation styling
            document.querySelectorAll('.conversation-item').forEach(item => {
                item.classList.remove('conversation-active');
            });
            const selectedConversation = document.querySelector(`[data-conversation-id="${conversationId}"]`);
            selectedConversation.classList.add('conversation-active');
            
            // Get conversation status
            currentConversationStatus = selectedConversation.getAttribute('data-conversation-status') || 'active';
            
            try {
                const response = await fetch(`/admin/chat/conversation/${conversationId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Failed to load conversation');
                }
                
                const conversation = await response.json();
                
                // Update header
                document.getElementById('chatHeader').classList.remove('hidden');
                document.getElementById('chatUserName').textContent = conversation.user_name || 'Guest User';
                document.getElementById('chatUserEmail').textContent = conversation.user_email || 'No email provided';
                
                // Show/hide end chat button based on status
                const endChatBtn = document.getElementById('endChatBtn');
                if (currentConversationStatus === 'ended') {
                    endChatBtn.classList.add('hidden');
                } else {
                    endChatBtn.classList.remove('hidden');
                }
                
                // Clear and load messages
                const messagesContainer = document.getElementById('chatMessages');
                messagesContainer.innerHTML = '';
                
                if (conversation.messages && conversation.messages.length > 0) {
                    conversation.messages.forEach(message => {
                        addMessageToChat(message);
                    });
                } else {
                    messagesContainer.innerHTML = `
                        <div class="text-center text-gray-500 py-8 sm:py-12">
                            <p class="text-sm">No messages yet. Start the conversation!</p>
                        </div>
                    `;
                }
                
                // Show appropriate input area
                if (currentConversationStatus === 'ended') {
                    document.getElementById('chatInput').classList.add('hidden');
                    document.getElementById('chatEnded').classList.remove('hidden');
                } else {
                    document.getElementById('chatInput').classList.remove('hidden');
                    document.getElementById('chatEnded').classList.add('hidden');
                    document.getElementById('replyInput').focus();
                }
                
                // Remove unread indicator for this conversation
                if (selectedConversation) {
                    const unreadIndicator = selectedConversation.querySelector('.unread-indicator');
                    if (unreadIndicator) {
                        unreadIndicator.remove();
                    }
                    selectedConversation.classList.remove('border-brand-red', 'bg-red-50');
                    selectedConversation.classList.add('border-transparent');
                }
                
            } catch (error) {
                console.error('Failed to load conversation:', error);
                alert('Failed to load conversation. Please try again.');
            } finally {
                isLoading = false;
            }
        }

        // Add message to chat
        function addMessageToChat(message) {
            const messagesContainer = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            
            const isUser = message.sender_type === 'user';
            const isBot = message.sender_type === 'bot';
            const time = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            
            messageDiv.className = `mb-3 sm:mb-4 flex ${isUser ? 'justify-start' : 'justify-end'}`;
            
            const bubbleClass = isUser 
                ? 'bg-gray-200 text-gray-800' 
                : isBot 
                ? 'bg-purple-100 text-purple-800' 
                : 'bg-gradient-brand text-white';
            
            messageDiv.innerHTML = `
                <div class="max-w-xs sm:max-w-sm lg:max-w-md">
                    <div class="${bubbleClass} rounded-lg px-3 sm:px-4 py-2 shadow-sm">
                        <p class="text-sm whitespace-pre-wrap">${escapeHtml(message.message)}</p>
                    </div>
                    <div class="text-xs text-gray-500 mt-1 ${isUser ? 'text-left' : 'text-right'}">
                        ${message.sender_name || (isUser ? 'User' : 'Admin')} • ${time}
                    </div>
                </div>
            `;
            
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Send reply
        async function sendReply() {
            if (!currentConversationId || isLoading || currentConversationStatus === 'ended') return;
            
            const input = document.getElementById('replyInput');
            const message = input.value.trim();
            
            if (!message) {
                input.focus();
                return;
            }
            
            // Show loading state
            const sendButton = document.getElementById('sendReply');
            const sendText = sendButton.querySelector('.send-text');
            const sendLoading = sendButton.querySelector('.send-loading');
            
            sendText.classList.add('hidden');
            sendLoading.classList.remove('hidden');
            sendButton.disabled = true;
            input.disabled = true;
            
            try {
                const response = await fetch(`/admin/chat/reply/${currentConversationId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message })
                });
                
                if (!response.ok) {
                    throw new Error('Failed to send message');
                }
                
                const data = await response.json();
                
                if (data.success) {
                    input.value = '';
                    addMessageToChat(data.message);
                    
                    // Update conversation list with new message
                    updateConversationLastMessage(currentConversationId, data.message);
                } else {
                    throw new Error(data.message || 'Failed to send message');
                }
            } catch (error) {
                console.error('Failed to send reply:', error);
                alert('Failed to send message. Please try again.');
            } finally {
                // Reset loading state
                sendText.classList.remove('hidden');
                sendLoading.classList.add('hidden');
                sendButton.disabled = false;
                input.disabled = false;
                input.focus();
            }
        }

        // End chat functionality
        async function endChat() {
            if (!currentConversationId || currentConversationStatus === 'ended') return;
            
            try {
                const response = await fetch(`/admin/chat/end/${currentConversationId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Failed to end chat');
                }
                
                const data = await response.json();
                
                if (data.success) {
                    // Update current conversation status
                    currentConversationStatus = 'ended';
                    
                    // Update UI
                    document.getElementById('chatInput').classList.add('hidden');
                    document.getElementById('chatEnded').classList.remove('hidden');
                    document.getElementById('endChatBtn').classList.add('hidden');
                    
                    // Update conversation list
                    const conversationElement = document.querySelector(`[data-conversation-id="${currentConversationId}"]`);
                    if (conversationElement) {
                        conversationElement.classList.add('conversation-ended');
                        conversationElement.setAttribute('data-conversation-status', 'ended');
                        
                        const nameElement = conversationElement.querySelector('h3');
                        if (nameElement && !nameElement.querySelector('.status-badge')) {
                            const badge = document.createElement('span');
                            badge.className = 'inline-block ml-2 px-2 py-1 text-xs bg-gray-200 text-gray-600 rounded status-badge';
                            badge.textContent = 'Ended';
                            nameElement.appendChild(badge);
                        }
                    }
                    
                    // Add system message to chat
                    addSystemMessage('Chat ended by admin');
                    
                } else {
                    throw new Error(data.message || 'Failed to end chat');
                }
            } catch (error) {
                console.error('Failed to end chat:', error);
                alert('Failed to end chat. Please try again.');
            }
        }

       // Add system message to chat
        function addSystemMessage(message) {
            const messagesContainer = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            
            messageDiv.className = 'mb-3 sm:mb-4 flex justify-center';
            messageDiv.innerHTML = `
                <div class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs">
                    ${escapeHtml(message)}
                </div>
            `;
            
            messagesContainer.appendChild(messageDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        // Update conversation in list with new message
        function updateConversationInList(conversation, message) {
            const conversationElement = document.querySelector(`[data-conversation-id="${conversation.id}"]`);
            if (!conversationElement) {
                // If conversation doesn't exist in list, reload the page to get fresh data
                location.reload();
                return;
            }

            // Update last message time
            const timeElement = conversationElement.querySelector('.last-message-time');
            if (timeElement) {
                timeElement.textContent = 'Just now';
            }

            // Update latest message preview
            const latestMessageElement = conversationElement.querySelector('.latest-message');
            if (latestMessageElement) {
                const messagePreview = message.message.length > 40 
                    ? message.message.substring(0, 40) + '...' 
                    : message.message;
                latestMessageElement.textContent = messagePreview;
            }

            // Add unread indicator if not current conversation
            if (currentConversationId !== conversation.id) {
                const nameElement = conversationElement.querySelector('h3');
                if (nameElement && !nameElement.querySelector('.unread-indicator')) {
                    const indicator = document.createElement('span');
                    indicator.className = 'inline-block w-2 h-2 bg-brand-red rounded-full ml-2 notification-pulse unread-indicator';
                    nameElement.appendChild(indicator);
                }
                
                // Add red border styling
                conversationElement.classList.add('border-brand-red', 'bg-red-50');
                conversationElement.classList.remove('border-transparent');
            }

            // Move conversation to top of list
            const conversationsList = document.getElementById('conversationsList');
            conversationsList.insertBefore(conversationElement, conversationsList.firstChild);
        }

        // Update conversation's last message (for admin replies)
        function updateConversationLastMessage(conversationId, message) {
            const conversationElement = document.querySelector(`[data-conversation-id="${conversationId}"]`);
            if (!conversationElement) return;

            // Update last message time
            const timeElement = conversationElement.querySelector('.last-message-time');
            if (timeElement) {
                timeElement.textContent = 'Just now';
            }

            // Update latest message preview
            const latestMessageElement = conversationElement.querySelector('.latest-message');
            if (latestMessageElement) {
                const messagePreview = message.message.length > 40 
                    ? message.message.substring(0, 40) + '...' 
                    : message.message;
                latestMessageElement.textContent = messagePreview;
            }
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Modal functionality
        function showEndChatModal() {
            document.getElementById('endChatModal').classList.remove('hidden');
        }

        function hideEndChatModal() {
            document.getElementById('endChatModal').classList.add('hidden');
        }

        // Request notification permission
        function requestNotificationPermission() {
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission().then(permission => {
                    console.log('Notification permission:', permission);
                });
            }
        }

        // Auto-resize textarea functionality
        function autoResizeInput(input) {
            input.style.height = 'auto';
            input.style.height = input.scrollHeight + 'px';
        }

        // Format time for messages
        function formatMessageTime(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffInHours = (now - date) / (1000 * 60 * 60);

            if (diffInHours < 24) {
                return date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            } else {
                return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            }
        }

        // Periodic refresh for conversation list
        function refreshConversationList() {
            fetch('/admin/chat/conversations-count', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.count !== undefined) {
                    document.getElementById('conversationCount').textContent = data.count;
                }
            })
            .catch(error => {
                console.error('Error refreshing conversation count:', error);
            });
        }

        // Initialize event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Pusher
            initializePusher();
            
            // Request notification permission
            requestNotificationPermission();

            // Send reply on Enter key (but allow Shift+Enter for new lines)
            document.getElementById('replyInput').addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendReply();
                }
            });

            // Send button click
            document.getElementById('sendReply').addEventListener('click', sendReply);

            // End chat button click
            document.getElementById('endChatBtn').addEventListener('click', showEndChatModal);

            // Modal event listeners
            document.getElementById('cancelEndChat').addEventListener('click', hideEndChatModal);
            document.getElementById('confirmEndChat').addEventListener('click', function() {
                hideEndChatModal();
                endChat();
            });

            // Close modal when clicking overlay
            document.getElementById('endChatModal').addEventListener('click', function(e) {
                if (e.target === this || e.target.classList.contains('modal-overlay')) {
                    hideEndChatModal();
                }
            });

            // Escape key to close modal
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideEndChatModal();
                }
            });

            // Auto-focus on reply input when conversation is loaded
            const replyInput = document.getElementById('replyInput');
            if (replyInput) {
                // Auto-resize functionality
                replyInput.addEventListener('input', function() {
                    autoResizeInput(this);
                });
            }

            // Refresh conversation count every 30 seconds
            setInterval(refreshConversationList, 30000);

            // Handle page visibility change to refresh when tab becomes active
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    refreshConversationList();
                }
            });

            // Handle connection lost/restored
            window.addEventListener('online', function() {
                console.log('Connection restored');
                refreshConversationList();
            });

            window.addEventListener('offline', function() {
                console.log('Connection lost');
            });

            // Prevent form submission on Enter in input fields
            document.querySelectorAll('input[type="text"]').forEach(input => {
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                    }
                });
            });
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (pusher) {
                pusher.disconnect();
            }
        });

        // Handle errors gracefully
        window.addEventListener('error', function(e) {
            console.error('Global error:', e.error);
        });

        // Service worker registration (if you have one)
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(function(error) {
                console.log('ServiceWorker registration failed:', error);
            });
        }

    </script>

</body>
</html>  
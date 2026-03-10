    <!-- Fixed Header -->
<header class="fixed top-0 left-0 right-0 bg-white shadow-lg z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <a href="/welcome" class="text-gradient-brand font-playfair text-2xl font-bold">El Royalithos</a>
            </div>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <button id="profileDropdown" class="flex items-center space-x-2 text-gray-700 hover:text-brand-purple">
                        <div class="w-8 h-8 bg-gradient-brand rounded-full flex items-center justify-center">
                            <span class="text-white font-medium text-sm">
                                {{ substr($userProfile->full_name ?? $userProfile->name ?? Auth::user()->name ?? 'U', 0, 1) }}
                            </span>
                        </div>
                        <span class="font-medium">
                            {{ $userProfile->full_name ?? $userProfile->name ?? Auth::user()->name ?? 'User' }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 ml-1" viewBox="0 0 512 512" fill="currentColor">
                            <path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/>
                        </svg>
                    </button>
                    <div id="dropdownMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg hidden">
                        <a href="#" onclick="showSection('profile')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="#" onclick="showSection('password')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Change Password</a>
                        <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
                        <form id="logout-form" action="/logout" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>



<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>


<script>
    // Dropdown toggle
    document.getElementById('profileDropdown').addEventListener('click', function() {
        const dropdown = document.getElementById('dropdownMenu');
        dropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownMenu');
        const button = document.getElementById('profileDropdown');
        
        if (!button.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    // Section switching
    function showSection(sectionName) {
        // Hide all sections
        const sections = document.querySelectorAll('.section');
        sections.forEach(section => {
            section.classList.add('hidden');
        });

        // Remove active state from all nav buttons
        const navButtons = document.querySelectorAll('.nav-btn');
        navButtons.forEach(btn => {
            btn.classList.remove('border-brand-purple', 'brand-purple');
            btn.classList.add('border-transparent', 'text-gray-500', 'hover:text-brand-purple');
        });

        // Show selected section
        document.getElementById(sectionName + '-section').classList.remove('hidden');

        // Add active state to clicked nav button
        event.target.classList.remove('border-transparent', 'text-gray-500', 'hover:text-brand-purple');
        event.target.classList.add('border-brand-purple', 'brand-purple');
    }

    // Auto-hide success/error messages after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert, [role="alert"]');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);



    //------------ELBOT----------------//

     class ChatWidget {
            constructor() {
                this.isOpen = false;
                this.messages = [];
                this.userInfo = { name: '', email: '' };
                this.sessionId = this.generateSessionId();
                this.pusher = null;
                this.channel = null;
                
                this.initializeElements();
                this.bindEvents();
                this.loadMessages();
                this.initializePusher();
            }

            initializeElements() {
                this.chatToggle = document.getElementById('chatToggle');
                this.chatPanel = document.getElementById('chatPanel');
                this.chatIcon = document.getElementById('chatIcon');
                this.closeIcon = document.getElementById('closeIcon');
                this.messagesContainer = document.getElementById('messagesContainer');
                this.messageInput = document.getElementById('messageInput');
                this.sendButton = document.getElementById('sendButton');
                this.userName = document.getElementById('userName');
                this.userEmail = document.getElementById('userEmail');
                this.userInfoSection = document.getElementById('userInfoSection');
                this.notificationBadge = document.getElementById('notificationBadge');
            }

            bindEvents() {
                this.chatToggle.addEventListener('click', () => this.toggleChat());
                this.sendButton.addEventListener('click', () => this.sendMessage());
                this.messageInput.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') this.sendMessage();
                });

                // Auto-hide user info after first message
                this.messageInput.addEventListener('input', () => {
                    if (this.messages.length > 0) {
                        this.userInfoSection.style.display = 'none';
                    }
                });
            }

            generateSessionId() {
                return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
            }

            initializePusher() {
                // Initialize Pusher for real-time updates
                try {
                    this.pusher = new Pusher('your_pusher_app_key', {
                        cluster: 'mt1'
                    });

                    this.channel = this.pusher.subscribe(`user-chat.${this.sessionId}`);
                    this.channel.bind('admin-reply', (data) => {
                        this.addMessage(data.message);
                        this.showNotification();
                    });
                } catch (error) {
                    console.log('Pusher not configured');
                }
            }

            toggleChat() {
                this.isOpen = !this.isOpen;
                
                if (this.isOpen) {
                    this.chatPanel.classList.remove('hidden');
                    this.chatIcon.classList.add('hidden');
                    this.closeIcon.classList.remove('hidden');
                    this.hideNotification();
                    this.messageInput.focus();
                } else {
                    this.chatPanel.classList.add('hidden');
                    this.chatIcon.classList.remove('hidden');
                    this.closeIcon.classList.add('hidden');
                }
            }

            async loadMessages() {
                try {
                    const response = await fetch('/chat/messages');
                    const data = await response.json();
                    
                    this.messages = data.messages || [];
                    this.renderMessages();
                } catch (error) {
                    console.error('Failed to load messages:', error);
                }
            }

            async sendMessage() {
                const message = this.messageInput.value.trim();
                if (!message) return;

                const userName = this.userName.value.trim();
                const userEmail = this.userEmail.value.trim();

                // Update user info if provided
                if (userName) this.userInfo.name = userName;
                if (userEmail) this.userInfo.email = userEmail;

                // Clear input
                this.messageInput.value = '';

                // Add message to UI immediately
                const userMessage = {
                    message: message,
                    sender_type: 'user',
                    sender_name: this.userInfo.name || 'You',
                    created_at: new Date().toISOString()
                };
                this.addMessage(userMessage);

                // Show typing indicator
                this.showTypingIndicator();

                try {
                    const response = await fetch('/chat/send', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({
                            message: message,
                            user_name: userName,
                            user_email: userEmail
                        })
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        // Hide user info section after first message
                        this.userInfoSection.style.display = 'none';
                        
                        // Reload messages to get any auto-replies
                        setTimeout(() => {
                            this.loadMessages();
                        }, 1000);
                    }
                } catch (error) {
                    console.error('Failed to send message:', error);
                    this.addMessage({
                        message: 'Sorry, there was an error sending your message. Please try again.',
                        sender_type: 'bot',
                        sender_name: 'ElBot',
                        created_at: new Date().toISOString()
                    });
                } finally {
                    this.hideTypingIndicator();
                }
            }

            addMessage(message) {
                this.messages.push(message);
                this.renderMessage(message);
                this.scrollToBottom();
            }

            renderMessages() {
                this.messagesContainer.innerHTML = '';
                this.messages.forEach(message => this.renderMessage(message));
                this.scrollToBottom();
            }

            renderMessage(message) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `mb-4 flex ${message.sender_type === 'user' ? 'justify-end' : 'justify-start'}`;

                const bubbleClass = message.sender_type === 'user' 
                    ? 'chat-bubble-user text-white' 
                    : message.sender_type === 'bot' 
                    ? 'chat-bubble-bot text-gray-800' 
                    : 'chat-bubble-admin text-gray-800';

                const time = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

                messageDiv.innerHTML = `
                    <div class="max-w-xs lg:max-w-md">
                        <div class="${bubbleClass} rounded-lg px-4 py-2 shadow-sm">
                            <p class="text-sm">${this.escapeHtml(message.message)}</p>
                        </div>
                        <div class="text-xs text-gray-500 mt-1 ${message.sender_type === 'user' ? 'text-right' : 'text-left'}">
                            ${message.sender_name} • ${time}
                        </div>
                    </div>
                `;

                this.messagesContainer.appendChild(messageDiv);
            }

            showTypingIndicator() {
                const typingDiv = document.createElement('div');
                typingDiv.id = 'typingIndicator';
                typingDiv.className = 'mb-4 flex justify-start';
                typingDiv.innerHTML = `
                    <div class="max-w-xs lg:max-w-md">
                        <div class="chat-bubble-bot text-gray-800 rounded-lg px-4 py-3 shadow-sm">
                            <div class="flex space-x-1">
                                <div class="typing-indicator"></div>
                                <div class="typing-indicator"></div>
                                <div class="typing-indicator"></div>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">ElBot is typing...</div>
                    </div>
                `;
                this.messagesContainer.appendChild(typingDiv);
                this.scrollToBottom();
            }

            hideTypingIndicator() {
                const typingIndicator = document.getElementById('typingIndicator');
                if (typingIndicator) {
                    typingIndicator.remove();
                }
            }

            showNotification() {
                if (!this.isOpen) {
                    this.notificationBadge.classList.remove('hidden');
                }
            }

            hideNotification() {
                this.notificationBadge.classList.add('hidden');
            }

            scrollToBottom() {
                this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
            }

            escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }
        }

        // Initialize chat widget when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Add CSRF token to page if not present
            if (!document.querySelector('meta[name="csrf-token"]')) {
                const meta = document.createElement('meta');
                meta.name = 'csrf-token';
                meta.content = '{{ csrf_token() }}'; // This should be replaced with actual Laravel token
                document.head.appendChild(meta);
            }

            new ChatWidget();
        });

        // Responsive adjustments
        window.addEventListener('resize', function() {
            const chatWidget = document.getElementById('chatWidget');
            const chatPanel = document.getElementById('chatPanel');
            
            if (window.innerWidth < 728) {
                // Mobile adjustments
                chatPanel.classList.remove('w-80', 'sm:w-96');
                chatPanel.classList.add('w-screen', 'h-screen');
                chatPanel.style.bottom = '0';
                chatPanel.style.right = '0';
                chatPanel.style.position = 'fixed';
            } else {
                // Desktop adjustments
                chatPanel.classList.remove('w-screen', 'h-screen');
                chatPanel.classList.add('w-80', 'sm:w-96');
                chatPanel.style.position = 'absolute';
            }
        });
</script>


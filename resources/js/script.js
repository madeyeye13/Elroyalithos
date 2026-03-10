 class VideoHeroSlider {
            constructor() {
                this.slides = document.querySelectorAll('.hero-slide');
                this.videoSlide = document.getElementById('videoSlide');
                this.video = document.getElementById('heroVideo');
                this.indicators = document.querySelectorAll('.indicator');
                this.prevBtn = document.getElementById('prevBtn');
                this.nextBtn = document.getElementById('nextBtn');
                this.progressBar = document.getElementById('progressBar');
                this.heroSection = document.getElementById('heroSection');
                
                this.currentSlide = 0; // 0 = video, 1-3 = slides
                this.slideCount = this.slides.length + 1; // +1 for video
                this.isTransitioning = false;
                this.autoSlideInterval = null;
                this.progressInterval = null;
                this.videoTimer = null;
                
                this.init();
            }
            
            init() {
                this.setupEventListeners();
                this.startVideoTimer();
                this.startProgressBar();
            }
            
            setupEventListeners() {
                // Navigation buttons
                this.prevBtn.addEventListener('click', () => this.prevSlide());
                this.nextBtn.addEventListener('click', () => this.nextSlide());
                
                // Indicators
                this.indicators.forEach((indicator, index) => {
                    indicator.addEventListener('click', () => this.goToSlide(index));
                });
                
                // Touch/swipe events
                this.setupTouchEvents();
                
                // Pause on hover
                this.heroSection.addEventListener('mouseenter', () => this.pauseAutoSlide());
                this.heroSection.addEventListener('mouseleave', () => this.resumeAutoSlide());
                
                // Video events
                this.video.addEventListener('loadeddata', () => {
                    this.video.currentTime = 0;
                });
            }
            
            setupTouchEvents() {
                let startX = 0;
                let endX = 0;
                let startY = 0;
                let endY = 0;
                
                this.heroSection.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                    startY = e.touches[0].clientY;
                }, { passive: true });
                
                this.heroSection.addEventListener('touchend', (e) => {
                    endX = e.changedTouches[0].clientX;
                    endY = e.changedTouches[0].clientY;
                    this.handleSwipe(startX, endX, startY, endY);
                }, { passive: true });
            }
            
            handleSwipe(startX, endX, startY, endY) {
                const deltaX = endX - startX;
                const deltaY = endY - startY;
                const minSwipeDistance = 50;
                
                if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > minSwipeDistance) {
                    if (deltaX > 0) {
                        this.prevSlide();
                    } else {
                        this.nextSlide();
                    }
                }
            }
            
            goToSlide(index) {
                if (this.isTransitioning || index === this.currentSlide) return;
                
                this.isTransitioning = true;
                
                // Hide current slide/video
                if (this.currentSlide === 0) {
                    this.videoSlide.classList.remove('active');
                    this.video.pause();
                } else {
                    this.slides[this.currentSlide - 1].classList.remove('active');
                }
                
                // Show target slide/video
                if (index === 0) {
                    this.videoSlide.classList.add('active');
                    this.video.currentTime = 0;
                    this.video.play();
                    this.startVideoTimer();
                } else {
                    this.slides[index - 1].classList.add('active');
                    this.startAutoSlide();
                }
                
                // Update indicators
                this.indicators[this.currentSlide].classList.remove('active');
                this.indicators[index].classList.add('active');
                
                this.currentSlide = index;
                this.resetProgressBar();
                
                setTimeout(() => {
                    this.isTransitioning = false;
                }, 800);
            }
            
            nextSlide() {
                const nextIndex = (this.currentSlide + 1) % this.slideCount;
                this.goToSlide(nextIndex);
            }
            
            prevSlide() {
                const prevIndex = (this.currentSlide - 1 + this.slideCount) % this.slideCount;
                this.goToSlide(prevIndex);
            }
            
            startVideoTimer() {
                this.clearTimers();
                this.videoTimer = setTimeout(() => {
                    if (!this.isTransitioning && this.currentSlide === 0) {
                        this.nextSlide();
                    }
                }, 28000); // 28 seconds
            }
            
            startAutoSlide() {
                this.clearTimers();
                this.autoSlideInterval = setInterval(() => {
                    if (!this.isTransitioning) {
                        this.nextSlide();
                    }
                }, 6000);
            }
            
            pauseAutoSlide() {
                this.clearTimers();
                if (this.currentSlide === 0) {
                    this.video.pause();
                }
                this.pauseProgressBar();
            }
            
            resumeAutoSlide() {
                if (this.currentSlide === 0) {
                    this.video.play();
                    this.startVideoTimer();
                } else {
                    this.startAutoSlide();
                }
                this.resumeProgressBar();
            }
            
            clearTimers() {
                if (this.autoSlideInterval) {
                    clearInterval(this.autoSlideInterval);
                    this.autoSlideInterval = null;
                }
                if (this.videoTimer) {
                    clearTimeout(this.videoTimer);
                    this.videoTimer = null;
                }
            }
            
            startProgressBar() {
                const duration = this.currentSlide === 0 ? 28000 : 6000;
                this.progressBar.style.width = '0%';
                this.progressBar.style.transition = `width ${duration}ms linear`;
                
                setTimeout(() => {
                    this.progressBar.style.width = '100%';
                }, 100);
                
                this.progressInterval = setTimeout(() => {
                    this.resetProgressBar();
                }, duration);
            }
            
            resetProgressBar() {
                if (this.progressInterval) {
                    clearTimeout(this.progressInterval);
                    this.progressInterval = null;
                }
                
                this.progressBar.style.transition = 'none';
                this.progressBar.style.width = '0%';
                
                setTimeout(() => {
                    const duration = this.currentSlide === 0 ? 28000 : 6000;
                    this.progressBar.style.transition = `width ${duration}ms linear`;
                    this.progressBar.style.width = '100%';
                    
                    this.progressInterval = setTimeout(() => {
                        this.resetProgressBar();
                    }, duration);
                }, 100);
            }
            
            pauseProgressBar() {
                if (this.progressInterval) {
                    clearTimeout(this.progressInterval);
                    this.progressInterval = null;
                }
                
                const currentWidth = this.progressBar.offsetWidth;
                const containerWidth = this.progressBar.parentElement.offsetWidth;
                const percentage = (currentWidth / containerWidth) * 100;
                
                this.progressBar.style.transition = 'none';
                this.progressBar.style.width = percentage + '%';
            }
            
            resumeProgressBar() {
                const currentWidth = this.progressBar.offsetWidth;
                const containerWidth = this.progressBar.parentElement.offsetWidth;
                const percentage = (currentWidth / containerWidth) * 100;
                const duration = this.currentSlide === 0 ? 28000 : 6000;
                const remainingTime = duration * (100 - percentage) / 100;
                
                this.progressBar.style.transition = `width ${remainingTime}ms linear`;
                this.progressBar.style.width = '100%';
                
                this.progressInterval = setTimeout(() => {
                    this.resetProgressBar();
                }, remainingTime);
            }
        }
        
        // Initialize the slider when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            new VideoHeroSlider();
        });


        //////////FEATURES


        // Add intersection observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px 0px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        // Observe all feature items
        document.querySelectorAll('.feature-item').forEach(item => {
            observer.observe(item);
        });

        // Add subtle parallax effect on scroll
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const featuresSection = document.querySelector('.features-section');
            
            if (featuresSection) {
                const rect = featuresSection.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    const parallax = scrolled * 0.1;
                    // featuresSection.style.transform = `translateY(${parallax}px)`;
                }
            }
        });

        // Add click interaction for feature items
        document.querySelectorAll('.feature-item').forEach(item => {
            item.addEventListener('click', () => {
                // Add a subtle pulse effect when clicked
                item.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    item.style.transform = '';
                }, 150);
            });
        });


        // Scroll-triggered animation (once only)
        let hasAnimated = false;
        
        function handleScroll() {
            if (hasAnimated) return;

            const section = document.getElementById('courses-section');
            if (!section) return; // Prevent error if section is missing

            const rect = section.getBoundingClientRect();
            const windowHeight = window.innerHeight;

            if (rect.top < windowHeight * 0.7) {
                hasAnimated = true;
                animateElements();
            }
        }

        function animateElements() {
            const elementsToAnimate = document.querySelectorAll('.animate-slide-up');
            
            elementsToAnimate.forEach((element, index) => {
                setTimeout(() => {
                    element.classList.add('visible');
                }, index * 100);
            });
        }

        // Event listeners
        window.addEventListener('scroll', handleScroll);
        document.addEventListener('DOMContentLoaded', handleScroll);

    


        document.addEventListener('DOMContentLoaded', () => {
    // Your entire reputation animation script here

    // IntersectionObserver options...
    const reputationObserverOptions = {
        threshold: 0.3,
        rootMargin: '0px 0px -100px 0px'
    };

    const reputationObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animate title
                const sectionTitle = entry.target.querySelectorAll('.section-title');
                sectionTitle.forEach(title => {
                    title.classList.add('animate');
                });

                // Animate counters
                const counterItems = entry.target.querySelectorAll('.counter-item');
                counterItems.forEach((item, index) => {
                    setTimeout(() => {
                        item.classList.add('animate');

                        const counterElement = item.querySelector('.counter-number');
                        const targetCount = parseInt(counterElement.getAttribute('data-count'));
                        animateCounter(counterElement, targetCount, 2500);
                    }, index * 200);
                });

                reputationObserver.unobserve(entry.target);
            }
        });
    }, reputationObserverOptions);

    const reputationSection = document.querySelector('.reputation-bg');
    if (reputationSection) {
        reputationObserver.observe(reputationSection);
    } else {
        console.warn("⚠️ '.reputation-bg' not found.");
    }

    // Fallback
    if (!window.IntersectionObserver) {
        setTimeout(() => {
            document.querySelectorAll('.section-title, .counter-item').forEach(el => {
                el.classList.add('animate');
            });

            document.querySelectorAll('.counter-number').forEach(el => {
                const target = parseInt(el.getAttribute('data-count'));
                animateCounter(el, target);
            });
        }, 500);
    }

    // Counter animation function
    function animateCounter(element, target, duration = 2000) {
        let start = 0;
        const startTime = performance.now();

        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            const current = Math.floor(start + (target - start) * easeOutQuart);

            element.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        }

        requestAnimationFrame(updateCounter);
    }
});




        ///ELBOT


        class ChatWidget {
    constructor() {
        this.isOpen = false;
        this.messages = [];
        this.userInfo = { name: '', email: '' };
        this.sessionId = this.getOrCreateSessionId();
        this.conversationId = this.getOrCreateConversationId();
        this.pusher = null;
        this.channel = null;
        this.hasMessages = false;
        this.chatStatus = 'active'; // 'active', 'ended', 'expired'
        this.chatEndTime = null;
        this.cleanupInterval = null;
        
        this.initializeElements();
        this.bindEvents();
        this.checkChatStatus();
        this.loadMessages();
        this.initializePusher();
        this.handleResponsive();
        this.loadUserInfo();
        this.startCleanupTimer();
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
        this.mobileBackBtn = document.getElementById('mobileBackBtn');
        this.desktopCloseBtn = document.getElementById('desktopCloseBtn');
        this.chatEndedBanner = document.getElementById('chatEndedBanner');
        this.startNewChatBtn = document.getElementById('startNewChatBtn');
        this.inputArea = document.getElementById('inputArea');
        this.chatStatusEl = document.getElementById('chatStatus');
        this.statusIndicator = document.getElementById('statusIndicator');
        this.statusText = document.getElementById('statusText');
    }

    bindEvents() {
        this.chatToggle.addEventListener('click', () => this.toggleChat());
        this.sendButton.addEventListener('click', () => this.sendMessage());
        this.mobileBackBtn.addEventListener('click', () => this.toggleChat());
        this.desktopCloseBtn.addEventListener('click', () => this.toggleChat());
        this.startNewChatBtn.addEventListener('click', () => this.startNewChat());
        
        this.messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.sendMessage();
        });

        window.addEventListener('resize', () => this.handleResponsive());
        
        // Handle page visibility change to check chat status
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.checkChatStatus();
            }
        });
    }

    checkChatStatus() {
        const storedStatus = this.getFromStorage('chat_status');
        const storedEndTime = this.getFromStorage('chat_end_time');
        
        if (storedStatus === 'ended' && storedEndTime) {
            const endTime = new Date(storedEndTime);
            const now = new Date();
            const timeDiff = now - endTime;
            
            // If more than 10 minutes have passed since chat ended
            if (timeDiff > 10 * 60 * 1000) {
                console.log('Chat expired, clearing data');
                this.clearExpiredChat();
            } else {
                console.log('Chat ended but not expired yet');
                this.setChatStatus('ended');
                this.chatEndTime = endTime;
            }
        } else if (storedStatus) {
            this.setChatStatus(storedStatus);
        } else {
            // No stored status, set to active
            this.setChatStatus('active');
        }
    }

    setChatStatus(status) {
        console.log('Setting chat status to:', status);
        this.chatStatus = status;
        this.saveToStorage('chat_status', status);
        
        switch (status) {
            case 'active':
                this.chatEndedBanner.classList.add('hidden');
                this.inputArea.classList.remove('opacity-50', 'pointer-events-none');
                this.statusIndicator.className = 'w-2 h-2 bg-green-400 rounded-full';
                this.statusText.textContent = 'Online';
                this.chatStatusEl.textContent = 'Typically replies within 1 minute';
                this.removeFromStorage('chat_end_time');
                break;
                
            case 'ended':
                this.chatEndedBanner.classList.remove('hidden');
                this.inputArea.classList.add('opacity-50', 'pointer-events-none');
                this.statusIndicator.className = 'w-2 h-2 bg-red-400 rounded-full';
                this.statusText.textContent = 'Offline';
                this.chatStatusEl.textContent = 'Chat session ended';
                
                // Set end time if not already set
                if (!this.chatEndTime) {
                    this.chatEndTime = new Date();
                    this.saveToStorage('chat_end_time', this.chatEndTime.toISOString());
                }
                break;
                
            case 'expired':
                this.clearExpiredChat();
                break;
        }
    }

    // FIXED: This method now properly saves ended state messages
    showEndedChatState() {
        // Check if we already have an end indicator message
        const hasEndIndicator = this.messages.some(msg => 
            msg.sender_type === 'system' && 
            msg.message.includes('This chat session has been ended')
        );
        
        if (!hasEndIndicator) {
            // Add system message about chat ending
            const endMessage = {
                id: 'chat-end-' + Date.now(),
                message: 'This chat session has been ended by our support team.',
                sender_type: 'system',
                sender_name: 'System',
                created_at: new Date().toISOString(),
                is_end_indicator: true
            };
            
            // Add to messages array and save to storage
            this.messages.push(endMessage);
            this.saveToStorage('chat_messages', JSON.stringify(this.messages));
            
            // Render the message
            this.renderMessage(endMessage);
            
            // Add visual separator
            this.addChatEndSeparator();
            
            this.scrollToBottom();
        }
    }

    // FIXED: New method to add visual separator that persists
    addChatEndSeparator() {
        const separatorDiv = document.createElement('div');
        separatorDiv.className = 'my-4 flex items-center justify-center chat-end-separator';
        separatorDiv.innerHTML = `
            <div class="flex-1 border-t border-gray-300"></div>
            <div class="px-4 text-xs text-gray-500 bg-gray-50 rounded-full py-1">Chat Ended</div>
            <div class="flex-1 border-t border-gray-300"></div>
        `;
        this.messagesContainer.appendChild(separatorDiv);
    }

    // FIXED: Updated to handle system messages properly
    addSystemMessage(message, messageType = 'system') {
        const systemMessage = {
            id: 'system-' + Date.now(),
            message: message,
            sender_type: 'system',
            sender_name: 'System',
            created_at: new Date().toISOString(),
            message_type: messageType
        };
        
        // Add to messages array and save to storage
        this.messages.push(systemMessage);
        this.saveToStorage('chat_messages', JSON.stringify(this.messages));
        
        // Render the message
        this.renderMessage(systemMessage);
        this.scrollToBottom();
    }

    startNewChat() {
        console.log('Starting new chat');
        
        // Clear all chat data
        this.clearChatData();
        
        // Generate new IDs
        this.sessionId = this.generateId();
        this.conversationId = this.generateId();
        this.saveToStorage('chat_session_id', this.sessionId);
        this.saveToStorage('chat_conversation_id', this.conversationId);
        
        // Reset state
        this.messages = [];
        this.hasMessages = false;
        this.setChatStatus('active');
        this.chatEndTime = null;
        
        // Re-initialize Pusher with new session
        if (this.pusher) {
            this.pusher.disconnect();
        }
        this.initializePusher();
        
        // Clear and reset UI
        this.messagesContainer.innerHTML = '';
        this.updateUserInfoVisibility();
        this.messageInput.focus();
        
        // Add welcome message
        this.addWelcomeMessage();
        
        console.log('New chat started with session ID:', this.sessionId);
    }

    clearExpiredChat() {
        console.log('Clearing expired chat');
        this.clearChatData();
        this.messages = [];
        this.hasMessages = false;
        this.setChatStatus('active');
        this.chatEndTime = null;
        this.messagesContainer.innerHTML = '';
        this.updateUserInfoVisibility();
        this.addWelcomeMessage();
    }

    clearChatData() {
        // Clear stored data
        const keysToRemove = [
            'chat_messages',
            'chat_status',
            'chat_end_time',
            'chat_session_id',
            'chat_conversation_id'
        ];
        
        keysToRemove.forEach(key => {
            this.removeFromStorage(key);
        });
        
        console.log('Chat data cleared');
    }

    addWelcomeMessage() {
        const welcomeMessage = {
            id: 'welcome-' + Date.now(),
            message: 'Hello! How can I help you today?',
            sender_type: 'bot',
            sender_name: 'ElBot',
            created_at: new Date().toISOString()
        };
        this.addMessage(welcomeMessage);
    }

    startCleanupTimer() {
        // Check every minute for expired chats
        this.cleanupInterval = setInterval(() => {
            if (this.chatStatus === 'ended' && this.chatEndTime) {
                const now = new Date();
                const timeDiff = now - this.chatEndTime;
                
                if (timeDiff > 10 * 60 * 1000) { // 10 minutes
                    console.log('Auto-clearing expired chat');
                    this.setChatStatus('expired');
                }
            }
        }, 60000); // Check every minute
    }

    initializePusher() {
        try {
            console.log('Initializing Pusher with session ID:', this.sessionId);
            
            this.pusher = new Pusher('e9967c181ece0b3c3f3d', {
                cluster: 'mt1'
            });

            const channelName = `user-chat.${this.sessionId}`;
            console.log('Subscribing to channel:', channelName);
            
            this.channel = this.pusher.subscribe(channelName);
            
            this.channel.bind('pusher:subscription_succeeded', () => {
                console.log('Successfully subscribed to channel:', channelName);
            });

            this.channel.bind('pusher:subscription_error', (error) => {
                console.error('Failed to subscribe to channel:', channelName, error);
            });

            // Bind to admin reply events
            this.channel.bind('admin-reply', (data) => {
                console.log('Received admin reply event:', data);
                
                if (data && data.message && this.chatStatus === 'active') {
                    this.addMessage(data.message);
                    this.showNotification();
                    console.log('Admin reply processed successfully');
                }
            });

            // FIXED: Better handling of chat-ended event
            this.channel.bind('chat-ended', (data) => {
                console.log('Chat ended by admin:', data);
                
                // Set chat status to ended immediately
                this.setChatStatus('ended');
                
                // Add end state with delay to ensure proper rendering
                setTimeout(() => {
                    this.showEndedChatState();
                    
                    // Show notification if chat is closed
                    if (!this.isOpen) {
                        this.showNotification();
                    }
                }, 100);
            });

            this.pusher.connection.bind('connected', () => {
                console.log('Pusher connected successfully');
            });

            this.pusher.connection.bind('disconnected', () => {
                console.log('Pusher disconnected');
            });

            this.pusher.connection.bind('error', (err) => {
                console.error('Pusher connection error:', err);
            });

        } catch (error) {
            console.error('Pusher initialization failed:', error);
        }
    }
    
    loadUserInfo() {
        const savedName = this.getFromStorage('chat_user_name');
        const savedEmail = this.getFromStorage('chat_user_email');
        
        if (savedName) {
            this.userName.value = savedName;
            this.userInfo.name = savedName;
        }
        if (savedEmail) {
            this.userEmail.value = savedEmail;
            this.userInfo.email = savedEmail;
        }
    }

    getOrCreateSessionId() {
        let sessionId = this.getFromStorage('chat_session_id');
        if (!sessionId) {
            sessionId = this.generateId();
            this.saveToStorage('chat_session_id', sessionId);
        }
        return sessionId;
    }

    getOrCreateConversationId() {
        let conversationId = this.getFromStorage('chat_conversation_id');
        if (!conversationId) {
            conversationId = this.generateId();
            this.saveToStorage('chat_conversation_id', conversationId);
        }
        return conversationId;
    }

    generateId() {
        return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
    }

    saveToStorage(key, value) {
        try {
            localStorage.setItem(key, value);
        } catch (e) {
            document.cookie = `${key}=${value}; expires=${new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toUTCString()}; path=/`;
        }
    }

    getFromStorage(key) {
        try {
            return localStorage.getItem(key);
        } catch (e) {
            const name = key + "=";
            const decodedCookie = decodeURIComponent(document.cookie);
            const ca = decodedCookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) === ' ') {
                    c = c.substring(1);
                }
                if (c.indexOf(name) === 0) {
                    return c.substring(name.length, c.length);
                }
            }
            return null;
        }
    }

    removeFromStorage(key) {
        try {
            localStorage.removeItem(key);
        } catch (e) {
            document.cookie = `${key}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/`;
        }
    }

    handleResponsive() {
        const chatPanel = this.chatPanel;
        const screenWidth = window.innerWidth;
        
        chatPanel.classList.remove('chat-widget-mobile', 'chat-widget-tablet', 'chat-widget-desktop');
        
        if (screenWidth < 768) {
            if (this.isOpen) {
                chatPanel.classList.add('chat-widget-mobile');
            }
        } else if (screenWidth >= 768 && screenWidth < 1024) {
            chatPanel.classList.add('chat-widget-tablet');
        } else {
            chatPanel.classList.add('chat-widget-desktop');
        }
    }

    toggleChat() {
        this.isOpen = !this.isOpen;
        
        if (this.isOpen) {
            this.chatPanel.classList.remove('hidden');
            this.chatIcon.classList.add('hidden');
            this.closeIcon.classList.remove('hidden');
            this.hideNotification();
            if (this.chatStatus === 'active') {
                this.messageInput.focus();
            }
            this.handleResponsive();
        } else {
            this.chatPanel.classList.add('hidden');
            this.chatIcon.classList.remove('hidden');
            this.closeIcon.classList.add('hidden');
            this.chatPanel.classList.remove('chat-widget-mobile');
        }
    }

    // FIXED: Better message loading with proper ended state handling
    async loadMessages() {
        try {
            const storedMessages = this.getFromStorage('chat_messages');
            if (storedMessages) {
                this.messages = JSON.parse(storedMessages);
                this.hasMessages = this.messages.some(msg => msg.sender_type === 'user');
                this.renderMessages();
                this.updateUserInfoVisibility();
                
                // If chat is ended, show the ended state UI
                if (this.chatStatus === 'ended') {
                    // Check if we need to add separator (if not already present)
                    const hasSeparator = document.querySelector('.chat-end-separator');
                    if (!hasSeparator) {
                        this.addChatEndSeparator();
                    }
                }
            } else if (this.chatStatus === 'active') {
                // No stored messages and chat is active, show welcome message
                this.addWelcomeMessage();
            }

            // Try to fetch messages from server only if chat is active
            if (this.chatStatus === 'active') {
                const response = await fetch(`/chat/messages?session_id=${this.sessionId}`);
                if (response.ok) {
                    const data = await response.json();
                    if (data.messages && data.messages.length > 0) {
                        this.messages = data.messages;
                        this.hasMessages = this.messages.some(msg => msg.sender_type === 'user');
                        this.renderMessages();
                        this.updateUserInfoVisibility();
                        this.saveToStorage('chat_messages', JSON.stringify(this.messages));
                    }
                }
            }
        } catch (error) {
            console.error('Failed to load messages:', error);
            // Show welcome message on error if no messages exist and chat is active
            if (this.messages.length === 0 && this.chatStatus === 'active') {
                this.addWelcomeMessage();
            }
        }
    }

    updateUserInfoVisibility() {
        if (this.hasMessages) {
            this.userInfoSection.style.display = 'none';
        } else {
            this.userInfoSection.style.display = 'block';
        }
    }

    async sendMessage() {
        if (this.chatStatus === 'ended') {
            // Show a message that chat has ended
            alert('This chat session has ended. Please click "Start New Chat" to begin a new conversation.');
            return;
        }

        const message = this.messageInput.value.trim();
        if (!message) return;

        const userName = this.userName.value.trim();
        const userEmail = this.userEmail.value.trim();

        if (userName) {
            this.userInfo.name = userName;
            this.saveToStorage('chat_user_name', userName);
        }
        if (userEmail) {
            this.userInfo.email = userEmail;
            this.saveToStorage('chat_user_email', userEmail);
        }

        this.messageInput.value = '';

        const userMessage = {
            id: Date.now(),
            message: message,
            sender_type: 'user',
            sender_name: this.userInfo.name || 'You',
            created_at: new Date().toISOString(),
            conversation_id: this.conversationId
        };
        this.addMessage(userMessage);

        this.hasMessages = true;
        this.updateUserInfoVisibility();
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
                    user_email: userEmail,
                    conversation_id: this.conversationId,
                    session_id: this.sessionId
                })
            });

            const data = await response.json();
            
            if (data.success) {
                if (data.conversation_id) {
                    this.conversationId = data.conversation_id;
                    this.saveToStorage('chat_conversation_id', this.conversationId);
                }

                if (data.bot_reply) {
                    this.addMessage(data.bot_reply);
                }
            } else {
                this.addMessage({
                    id: Date.now(),
                    message: 'Sorry, there was an error sending your message. Please try again.',
                    sender_type: 'bot',
                    sender_name: 'ElBot',
                    created_at: new Date().toISOString()
                });
            }
        } catch (error) {
            console.error('Failed to send message:', error);
            this.addMessage({
                id: Date.now(),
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
        const existingMessage = this.messages.find(m => 
            m.id === message.id || 
            (m.message === message.message && 
             m.sender_type === message.sender_type && 
             Math.abs(new Date(m.created_at) - new Date(message.created_at)) < 1000)
        );
        
        if (!existingMessage) {
            this.messages.push(message);
            this.renderMessage(message);
            this.scrollToBottom();
            this.saveToStorage('chat_messages', JSON.stringify(this.messages));
        }
    }

    renderMessages() {
        this.messagesContainer.innerHTML = '';
        this.messages.forEach(message => this.renderMessage(message));
        
        // Add separator after rendering all messages if chat is ended
        if (this.chatStatus === 'ended') {
            this.addChatEndSeparator();
        }
        
        this.scrollToBottom();
    }

    // FIXED: Better rendering for system messages
    renderMessage(message) {
        const messageDiv = document.createElement('div');
        
        if (message.sender_type === 'system') {
            messageDiv.className = 'mb-4 flex justify-center';
        } else {
            messageDiv.className = `mb-4 flex ${message.sender_type === 'user' ? 'justify-end' : 'justify-start'}`;
        }

        let bubbleClass;
        if (message.sender_type === 'user') {
            bubbleClass = 'chat-bubble-user text-white';
        } else if (message.sender_type === 'system') {
            bubbleClass = 'bg-yellow-100 text-yellow-800 border border-yellow-300';
        } else {
            bubbleClass = 'chat-bubble-bot text-gray-800';
        }

        const time = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

        if (message.sender_type === 'system') {
            messageDiv.innerHTML = `
                <div class="max-w-xs lg:max-w-md">
                    <div class="${bubbleClass} rounded-lg px-4 py-2 text-center">
                        <p class="text-sm font-medium">${this.escapeHtml(message.message)}</p>
                    </div>
                    <div class="text-xs text-gray-500 mt-1 text-center">
                        ${time}
                    </div>
                </div>
            `;
        } else {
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
        }

        this.messagesContainer.appendChild(messageDiv);
    }

    showTypingIndicator() {
        this.hideTypingIndicator();
        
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
            
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification('New message from ElBot', {
                    body: 'You have a new message',
                    icon: '/favicon.ico'
                });
            }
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

    // Cleanup when widget is destroyed
    destroy() {
        if (this.cleanupInterval) {
            clearInterval(this.cleanupInterval);
        }
        if (this.pusher) {
            this.pusher.disconnect();
        }
    }
    }

    // Initialize chat widget when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = 'demo-csrf-token';
            document.head.appendChild(meta);
        }

        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }

        new ChatWidget();
    });

        

        


        /////GALLERY



    document.addEventListener('DOMContentLoaded', () => {
    const images = document.querySelectorAll('.image-grid img');
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const imageNumber = document.getElementById('image-number');
    const closeLightbox = document.getElementById('close-lightbox');
    const zoomIn = document.getElementById('zoom-in');
    const zoomOut = document.getElementById('zoom-out');
    const prevArrow = document.getElementById('prev-arrow');
    const nextArrow = document.getElementById('next-arrow');
    const lightboxImageContainer = document.getElementById('lightbox-image-container');
    let currentIndex = 0;
    let isZoomed = false;
    let scale = 1;
    let startX = 0;
    let startY = 0;
    let originX = 0;
    let originY = 0;
  
    images.forEach(image => {
        image.addEventListener('click', () => {
            currentIndex = parseInt(image.dataset.index) - 1;
            openLightbox(image.src, currentIndex + 1);
        });
    });
  
    closeLightbox.addEventListener('click', () => {
        lightbox.classList.add('hidden');
        resetZoom();
    });
  
    zoomIn.addEventListener('click', () => {
        if (!isZoomed) {
            scale = 2;
            isZoomed = true;
            lightboxImage.style.transform = `scale(${scale})`;
            lightboxImageContainer.style.overflow = 'auto';
        }
    });
  
    zoomOut.addEventListener('click', () => {
        if (isZoomed) {
            resetZoom();
        }
    });
  
    prevArrow.addEventListener('click', () => {
        if (!isZoomed) {
            currentIndex = (currentIndex > 0) ? currentIndex - 1 : images.length - 1;
            updateLightboxImage();
        }
    });
  
    nextArrow.addEventListener('click', () => {
        if (!isZoomed) {
            currentIndex = (currentIndex < images.length - 1) ? currentIndex + 1 : 0;
            updateLightboxImage();
        }
    });
  
    lightbox.addEventListener('wheel', (e) => {
        e.preventDefault();
    }, { passive: false });
  
    function openLightbox(src, index) {
        lightboxImage.src = src;
        imageNumber.textContent = `Image ${index}`;
        lightbox.classList.remove('hidden');
    }
  
    function updateLightboxImage() {
        lightboxImage.src = images[currentIndex].src;
        imageNumber.textContent = `Image ${currentIndex + 1}`;
        resetZoom();
    }
  
    function resetZoom() {
        scale = 1;
        isZoomed = false;
        lightboxImage.style.transform = `scale(${scale})`;
        lightboxImage.style.left = `0px`;
        lightboxImage.style.top = `0px`;
        lightboxImageContainer.style.overflow = 'hidden';
    }
  
    // Move image when zoomed
    lightboxImageContainer.addEventListener('mousedown', (e) => {
        if (isZoomed) {
            e.preventDefault();
            startX = e.clientX - originX;
            startY = e.clientY - originY;
            lightboxImageContainer.addEventListener('mousemove', moveImage);
        }
    });
  
    window.addEventListener('mouseup', () => {
        lightboxImageContainer.removeEventListener('mousemove', moveImage);
    });
  
    function moveImage(e) {
        if (isZoomed) {
            originX = e.clientX - startX;
            originY = e.clientY - startY;
            lightboxImage.style.transform = `translate(${originX}px, ${originY}px) scale(${scale})`;
        }
    }
  
    // Pinch to zoom
    let initialDistance = 0;
  
    lightboxImageContainer.addEventListener('touchstart', (e) => {
        if (e.touches.length === 2) {
            initialDistance = getDistance(e.touches[0], e.touches[1]);
        }
    });
  
    lightboxImageContainer.addEventListener('touchmove', (e) => {
        if (e.touches.length === 2) {
            const currentDistance = getDistance(e.touches[0], e.touches[1]);
            const scaleChange = currentDistance / initialDistance;
            scale = Math.min(Math.max(1, scale * scaleChange), 3); // limit zoom level between 1 and 3
            lightboxImage.style.transform = `scale(${scale})`;
            initialDistance = currentDistance;
            isZoomed = scale > 1;
        }
    });
  
    function getDistance(touch1, touch2) {
        return Math.sqrt(
            Math.pow(touch2.clientX - touch1.clientX, 2) +
            Math.pow(touch2.clientY - touch1.clientY, 2)
        );
    }
  })


  
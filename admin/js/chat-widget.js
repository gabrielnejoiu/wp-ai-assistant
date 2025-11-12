(function($) {
    'use strict';

    /**
     * WP AI Assistant Chat Widget
     */
    class WPAIAssistant {
        constructor() {
            this.isOpen = false;
            this.messages = [];
            this.context = null;
            this.isTyping = false;

            // Check if enabled
            if (!wpaiData.enabled) {
                return;
            }

            this.init();
        }

        init() {
            this.injectWidget();
            this.detectContext();
            this.bindEvents();
            this.addWelcomeMessage();
        }

        injectWidget() {
            const widgetHTML = `
                <div id="wpai-assistant" class="wpai-assistant">
                    <button id="wpai-toggle" class="wpai-toggle" aria-label="AI Assistant" title="AI Assistant - Ask me anything!">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/>
                        </svg>
                        <span class="wpai-badge" style="display:none;">1</span>
                    </button>

                    <div id="wpai-chat-window" class="wpai-chat-window" style="display: none;">
                        <div class="wpai-header">
                            <div class="wpai-header-content">
                                <div class="wpai-avatar">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3>AI Assistant</h3>
                                    <span class="wpai-status">Ready to help</span>
                                </div>
                            </div>
                            <button class="wpai-close" aria-label="Close">&times;</button>
                        </div>

                        <div class="wpai-messages"></div>

                        <div class="wpai-quick-actions"></div>

                        <div class="wpai-input-area">
                            <textarea
                                id="wpai-input"
                                placeholder="Ask me anything :)."
                                rows="1"
                            ></textarea>
                            <button id="wpai-send" class="wpai-send" title="Send message">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                                </svg>
                            </button>
                        </div>

                        <div class="wpai-footer">
                            <button class="wpai-clear-history" title="Clear conversation history">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                </svg>
                                Clear History
                            </button>
                        </div>
                    </div>
                </div>
            `;

            $('body').append(widgetHTML);
        }

        detectContext() {
            $.post(wpaiData.ajaxurl, {
                action: 'wpai_get_context',
                nonce: wpaiData.nonce
            }, (response) => {
                if (response.success) {
                    this.context = response.data;
                    this.updateQuickActions();
                }
            });
        }

        bindEvents() {
            $('#wpai-toggle').on('click', () => this.toggleChat());
            $('.wpai-close').on('click', () => this.closeChat());
            $('#wpai-send').on('click', () => this.sendMessage());
            $('.wpai-clear-history').on('click', () => this.clearHistory());

            $('#wpai-input').on('keypress', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            });

            // Auto-resize textarea
            $('#wpai-input').on('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 100) + 'px';
            });
        }

        toggleChat() {
            this.isOpen = !this.isOpen;
            $('#wpai-chat-window').toggle(this.isOpen);

            if (this.isOpen) {
                $('#wpai-input').focus();
                $('.wpai-badge').hide();
            }
        }

        closeChat() {
            this.isOpen = false;
            $('#wpai-chat-window').hide();
        }

        addWelcomeMessage() {
            const userName = wpaiData.userName || 'there';
            this.addMessage('assistant',
                `Hi ${userName}! 👋 I'm your WordPress AI Assistant. I know all about your site, plugins, and WordPress features. What can I help you with today?`
            );
        }

        updateQuickActions() {
            if (!this.context) return;

            $.post(wpaiData.ajaxurl, {
                action: 'wpai_get_suggestions',
                nonce: wpaiData.nonce,
                context: JSON.stringify(this.context)
            }, (response) => {
                if (response.success) {
                    this.renderQuickActions(response.data);
                }
            });
        }

        renderQuickActions(suggestions) {
            const $container = $('.wpai-quick-actions');
            $container.empty();

            if (!suggestions || suggestions.length === 0) return;

            // Only show if first message
            if (this.messages.length > 1) return;

            $container.append('<p class="wpai-quick-label">Quick questions:</p>');

            suggestions.forEach(question => {
                const $chip = $('<button class="wpai-quick-chip"></button>')
                    .text(question)
                    .on('click', () => {
                        $('#wpai-input').val(question);
                        this.sendMessage();
                    });

                $container.append($chip);
            });
        }

        sendMessage() {
            const $input = $('#wpai-input');
            const message = $input.val().trim();

            if (!message || this.isTyping) return;

            // Add user message
            this.addMessage('user', message);
            $input.val('').css('height', 'auto');

            // Clear quick actions
            $('.wpai-quick-actions').empty();

            // Show typing indicator
            this.showTyping();

            // Send to AI
            $.post(wpaiData.ajaxurl, {
                action: 'wpai_chat',
                nonce: wpaiData.nonce,
                message: message,
                history: JSON.stringify(this.messages.slice(-20)), // Last 20 messages
                context: JSON.stringify(this.context)
            }, (response) => {
                this.hideTyping();

                // Debug logging
                console.log('WPAI Response:', response);

                if (response.success) {
                    console.log('AI Message:', response.data.message);
                    this.addMessage('assistant', response.data.message);
                } else {
                    console.error('WPAI Error:', response);
                    const errorMsg = response.data && response.data.message
                        ? response.data.message
                        : 'Sorry, I encountered an error. Please try again.';
                    this.addMessage('error', errorMsg);
                }
            }).fail((xhr, status, error) => {
                this.hideTyping();
                console.error('WPAI AJAX Error:', xhr, status, error);
                this.addMessage('error', 'Connection error. Please check your internet and try again.');
            });
        }

        addMessage(role, content) {
            const $messages = $('.wpai-messages');
            const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            const avatarHTML = role === 'assistant' ? `
                <div class="wpai-avatar-small">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                    </svg>
                </div>
            ` : '';

            const messageHTML = `
                <div class="wpai-message wpai-message-${role}">
                    ${avatarHTML}
                    <div class="wpai-message-content">
                        <p>${this.formatMessage(content)}</p>
                        <span class="wpai-time">${timestamp}</span>
                    </div>
                </div>
            `;

            $messages.append(messageHTML);
            this.scrollToBottom();

            // Save to history (except error messages)
            if (role !== 'error') {
                this.messages.push({ role, content, timestamp });
            }
        }

        formatMessage(text) {
            // Convert markdown-style formatting
            let formatted = text
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/`(.*?)`/g, '<code>$1</code>')
                .replace(/\n/g, '<br>');

            // Convert URLs to links
            formatted = formatted.replace(
                /(https?:\/\/[^\s]+)/g,
                '<a href="$1" target="_blank" rel="noopener">$1</a>'
            );

            return formatted;
        }

        showTyping() {
            this.isTyping = true;
            const typingHTML = `
                <div class="wpai-message wpai-typing">
                    <div class="wpai-avatar-small">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                    </div>
                    <div class="wpai-typing-indicator">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            `;
            $('.wpai-messages').append(typingHTML);
            this.scrollToBottom();
        }

        hideTyping() {
            this.isTyping = false;
            $('.wpai-typing').remove();
        }

        scrollToBottom() {
            const $messages = $('.wpai-messages');
            $messages.scrollTop($messages[0].scrollHeight);
        }

        clearHistory() {
            if (!confirm('Are you sure you want to clear your conversation history? This cannot be undone.')) {
                return;
            }

            $.post(wpaiData.ajaxurl, {
                action: 'wpai_clear_history',
                nonce: wpaiData.nonce
            }, (response) => {
                if (response.success) {
                    this.messages = [];
                    $('.wpai-messages').empty();
                    this.addWelcomeMessage();
                    this.updateQuickActions();
                } else {
                    alert('Failed to clear history. Please try again.');
                }
            });
        }
    }

    // Initialize on document ready
    $(document).ready(() => {
        if (typeof wpaiData !== 'undefined') {
            new WPAIAssistant();
        }
    });

})(jQuery);

/**
 * Chat Widget JavaScript for Supportify
 *
 * Handles real-time chat functionality using Supabase
 *
 * @package Supportify
 * @since   1.0.0
 */

(function ($) {
    'use strict';

    let supabaseClient = null;
    let currentChatId = null;
    let realtimeChannel = null;

    $(document).ready(function () {
        console.log('🚀 Supportify Chat Widget Loading...');

        // Validate required objects
        if (typeof supportifyPublic === 'undefined') {
            console.error('❌ supportifyPublic is not defined!');
            showError('Chat configuration error. Please refresh the page.');
            return;
        }

        console.log('✓ supportifyPublic loaded:', supportifyPublic);

        // Check if Supabase is configured
        if (!supportifyPublic.is_ready || !supportifyPublic.supabase.url) {
            console.error('❌ Supabase is not configured');
            showError('Chat is not configured. Please contact support.');
            return;
        }

        console.log('✓ Supabase configured');

        // Initialize Supabase client
        initializeSupabase();

        // Auto-create chat session on page load
        setTimeout(function () {
            console.log('📞 Creating chat session...');
            createChatSession();
        }, 500);

        // Send message button
        $('#supportify-send-message').on('click', function (e) {
            e.preventDefault();
            console.log('📤 Send button clicked');
            sendMessage();
        });

        // Send message on Enter (Shift+Enter for new line)
        $('#supportify-chat-message-input').on('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                console.log('⌨️ Enter pressed');
                sendMessage();
            }
        });

        // Minimize button
        $('#supportify-minimize-chat').on('click', function () {
            if (confirm('Close the chat window?')) {
                window.history.back();
            }
        });

        console.log('✅ Supportify Chat Widget Ready!');
    });

    /**
     * Initialize Supabase client
     */
    function initializeSupabase() {
        if (typeof supabase === 'undefined') {
            console.error('❌ Supabase library not loaded!');
            return;
        }

        if (supportifyPublic.supabase.url) {
            supabaseClient = supabase.createClient(
                supportifyPublic.supabase.url,
                supportifyPublic.supabase.apiKey
            );
            console.log('✓ Supabase client initialized');
        }
    }

    /**
     * Create new chat session
     */
    function createChatSession() {
        $.ajax({
            url: supportifyPublic.ajax_url,
            type: 'POST',
            data: {
                action: 'supportify_create_chat',
                nonce: supportifyPublic.nonce
            },
            success: function (response) {
                if (response.success && response.data.chat) {
                    currentChatId = response.data.chat[0].id;
                    loadChatMessages();
                    subscribeToRealtimeMessages();
                }
            },
            error: function () {
                showError('Failed to create chat session');
            }
        });
    }

    /**
     * Load chat messages
     */
    function loadChatMessages() {
        if (!currentChatId) return;

        $.ajax({
            url: supportifyPublic.ajax_url,
            type: 'POST',
            data: {
                action: 'supportify_get_chat_messages',
                nonce: supportifyPublic.nonce,
                chat_id: currentChatId
            },
            success: function (response) {
                if (response.success && response.data.messages) {
                    renderMessages(response.data.messages);
                }
            }
        });
    }

    /**
     * Subscribe to realtime messages
     */
    function subscribeToRealtimeMessages() {
        if (!supabaseClient || !currentChatId) return;

        realtimeChannel = supabaseClient
            .channel('chat_messages_' + currentChatId)
            .on(
                'postgres_changes',
                {
                    event: 'INSERT',
                    schema: 'public',
                    table: 'chat_messages',
                    filter: 'chat_id=eq.' + currentChatId
                },
                function (payload) {
                    appendMessage(payload.new);
                    scrollToBottom();
                }
            )
            .subscribe();
    }

    /**
     * Send message
     */
    function sendMessage() {
        console.log('📨 sendMessage() called');

        const $input = $('#supportify-chat-message-input');
        const message = $input.val().trim();

        console.log('Message value:', message);
        console.log('Current chat ID:', currentChatId);

        if (!message) {
            console.warn('⚠️ Empty message, ignoring');
            return;
        }

        if (!currentChatId) {
            console.error('❌ No chat ID! Creating chat first...');
            showError('Please wait, initializing chat...');
            createChatSession();
            return;
        }

        console.log('✓ Sending message to chat:', currentChatId);

        // Disable input while sending
        $input.prop('disabled', true);
        $('#supportify-send-message').prop('disabled', true);

        const ajaxData = {
            action: 'supportify_send_chat_message',
            nonce: supportifyPublic.nonce,
            chat_id: currentChatId,
            message: message
        };

        console.log('AJAX data:', ajaxData);

        $.ajax({
            url: supportifyPublic.ajax_url,
            type: 'POST',
            data: ajaxData,
            success: function (response) {
                console.log('✓ AJAX success:', response);

                if (response.success) {
                    $input.val('');
                    console.log('✅ Message sent successfully!');
                    // Message will appear via realtime subscription or manual reload
                    loadChatMessages();
                } else {
                    console.error('❌ Server returned error:', response);
                    showError(response.data.message || 'Failed to send message');
                }
            },
            error: function (xhr, status, error) {
                console.error('❌ AJAX error:', { xhr, status, error });
                console.error('Response text:', xhr.responseText);
                showError('Failed to send message. Please try again.');
            },
            complete: function () {
                console.log('AJAX complete');
                $input.prop('disabled', false);
                $('#supportify-send-message').prop('disabled', false);
                $input.focus();
            }
        });
    }

    /**
     * Render messages
     */
    function renderMessages(messages) {
        const $container = $('#supportify-chat-messages');

        // Clear existing messages (keep welcome message)
        $container.find('.supportify-message').remove();

        messages.forEach(function (msg) {
            appendMessage(msg);
        });

        scrollToBottom();
    }

    /**
     * Append single message
     */
    function appendMessage(msg) {
        const senderLabel = msg.sender_type === 'agent' ? 'Support Agent' : 'You';
        const messageHTML = `
			<div class="supportify-message message-${msg.sender_type}">
				<div class="message-avatar">
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
						<circle cx="12" cy="7" r="4"></circle>
					</svg>
				</div>
				<div class="message-content-wrapper">
					<div class="message-info">
						<span class="message-sender">${senderLabel}</span>
						<span class="message-time">${formatTime(msg.created_at)}</span>
					</div>
					<div class="message-content">
						<p>${escapeHtml(msg.message)}</p>
					</div>
				</div>
			</div>
		`;

        $('#supportify-chat-messages').append(messageHTML);
    }

    /**
     * Scroll to bottom of messages
     */
    function scrollToBottom() {
        const $messages = $('#supportify-chat-messages');
        $messages.scrollTop($messages[0].scrollHeight);
    }

    /**
     * Show error message
     */
    function showError(message) {
        const errorHTML = `
			<div class="supportify-message message-agent">
				<div class="message-content" style="background-color: #f8d7da; color: #721c24;">
					<p>${escapeHtml(message)}</p>
				</div>
			</div>
		`;
        $('#supportify-chat-messages').append(errorHTML);
        scrollToBottom();
    }

    /**
     * Format time
     */
    function formatTime(dateString) {
        const date = new Date(dateString);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    /**
     * Escape HTML to prevent XSS
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

})(jQuery);

/**
 * Admin JavaScript for Supportify
 *
 * @package Supportify
 * @since   1.0.0
 */

(function($) {
	'use strict';

	$(document).ready(function() {
		
		// Test Connection Button
		$('#supportify-test-connection').on('click', function() {
			const $button = $(this);
			const $result = $('#supportify-connection-result');
			
			$button.prop('disabled', true).text('Testing...');
			$result.removeClass('success error').html('');
			
			$.ajax({
				url: supportifyAdmin.ajax_url,
				type: 'POST',
				data: {
					action: 'supportify_test_connection',
					nonce: supportifyAdmin.nonce
				},
				success: function(response) {
					if (response.success) {
						$result.addClass('success').html('✓ ' + response.data.message);
					} else {
						$result.addClass('error').html('✗ ' + response.data.message);
					}
				},
				error: function() {
					$result.addClass('error').html('✗ Connection test failed.');
				},
				complete: function() {
					$button.prop('disabled', false).text('Test Connection');
				}
			});
		});

		// Load Admin Chats
		if ($('#supportify-chats-container').length) {
			loadAdminChats();
		}

		// Load Admin Tickets
		if ($('#supportify-tickets-list').length) {
			const status = $('#supportify-tickets-list').data('status');
			loadAdminTickets(status);
		}

		// Handle Ticket Status Change
		$(document).on('change', '.supportify-ticket-status-select', function() {
			const ticketId = $(this).data('ticket-id');
			const newStatus = $(this).val();
			
			updateTicketStatus(ticketId, newStatus);
		});
	});

	/**
	 * Load admin chats list
	 */
	function loadAdminChats() {
		$.ajax({
			url: supportifyAdmin.ajax_url,
			type: 'POST',
			data: {
				action: 'supportify_get_admin_chats',
				nonce: supportifyAdmin.nonce
			},
			success: function(response) {
				if (response.success && response.data.chats) {
					renderChats(response.data.chats);
				} else {
					$('#supportify-chats-container').html('<p>No active chats found.</p>');
				}
			},
			error: function() {
				$('#supportify-chats-container').html('<p>Error loading chats.</p>');
			}
		});
	}

	/**
	 * Render chats list
	 */
	function renderChats(chats) {
		const template = $('#tmpl-supportify-chat-item').html();
		const $container = $('#supportify-chats-container');
		
		$container.empty();
		
		if (chats.length === 0) {
			$container.html('<p style="padding: 15px;">No chats available.</p>');
			return;
		}
		
		chats.forEach(function(chat) {
			const html = template
				.replace(/{{ data.id }}/g, chat.id)
				.replace(/{{ data.session_id }}/g, chat.session_id || 'N/A')
				.replace(/{{ data.status }}/g, chat.status)
				.replace(/{{ data.created_at }}/g, formatDate(chat.created_at));
			
			$container.append(html);
		});
		
		// Handle chat item click
		$('.supportify-chat-item').on('click', function() {
			$('.supportify-chat-item').removeClass('active');
			$(this).addClass('active');
			
			const chatId = $(this).data('chat-id');
			// Load chat messages (would implement full chat view here)
			loadChatMessages(chatId);
		});
	}

	/**
	 * Load chat messages (placeholder)
	 */
	function loadChatMessages(chatId) {
		const $conversation = $('#supportify-chat-conversation');
		$conversation.html('<div style="padding: 20px;"><p>Chat ID: ' + chatId + '</p><p>Message view would be implemented here with realtime updates.</p></div>');
	}

	/**
	 * Load admin tickets
	 */
	function loadAdminTickets(status) {
		const data = {
			action: 'supportify_get_admin_tickets',
			nonce: supportifyAdmin.nonce
		};
		
		if (status && status !== 'all') {
			data.status = status;
		}
		
		$.ajax({
			url: supportifyAdmin.ajax_url,
			type: 'POST',
			data: data,
			success: function(response) {
				if (response.success && response.data.tickets) {
					renderTicketsTable(response.data.tickets);
				} else {
					$('#supportify-tickets-list').html('<p>No tickets found.</p>');
				}
			},
			error: function() {
				$('#supportify-tickets-list').html('<p>Error loading tickets.</p>');
			}
		});
	}

	/**
	 * Render tickets table
	 */
	function renderTicketsTable(tickets) {
		const template = $('#tmpl-supportify-ticket-row').html();
		const $container = $('#supportify-tickets-list');
		
		let tableHTML = '<table class="wp-list-table widefat fixed striped"><thead><tr>';
		tableHTML += '<th>ID</th><th>Subject</th><th>Status</th><th>Priority</th><th>Date</th><th>Actions</th>';
		tableHTML += '</tr></thead><tbody>';
		
		if (tickets.length === 0) {
			tableHTML += '<tr><td colspan="6">No tickets found.</td></tr>';
		} else {
			tickets.forEach(function(ticket) {
				// Use Underscore.js template if available, otherwise simple replace
				let row = template
					.replace(/{{ data.id }}/g, ticket.id)
					.replace(/{{ data.id.substring\(0, 8\) }}/g, ticket.id.substring(0, 8))
					.replace(/{{ data.subject }}/g, ticket.subject)
					.replace(/{{ data.status }}/g, ticket.status)
					.replace(/{{ data.priority }}/g, ticket.priority)
					.replace(/{{ data.created_at }}/g, formatDate(ticket.created_at));
				
				// Handle conditional attributes (simple approach)
				const statusOptions = ['open', 'pending', 'solved', 'closed'];
				statusOptions.forEach(function(s) {
					const regex = new RegExp('<# if \\(data.status === \'' + s + '\'\\) { #>selected<# } #>', 'g');
					row = row.replace(regex, ticket.status === s ? 'selected' : '');
				});
				
				tableHTML += row;
			});
		}
		
		tableHTML += '</tbody></table>';
		$container.html(tableHTML);
	}

	/**
	 * Update ticket status
	 */
	function updateTicketStatus(ticketId, newStatus) {
		$.ajax({
			url: supportifyAdmin.ajax_url,
			type: 'POST',
			data: {
				action: 'supportify_update_ticket_status',
				nonce: supportifyAdmin.nonce,
				ticket_id: ticketId,
				status: newStatus
			},
			success: function(response) {
				if (response.success) {
					// Show success feedback (could add a notice)
					console.log('Ticket status updated');
				}
			},
			error: function() {
				alert('Error updating ticket status');
			}
		});
	}

	/**
	 * Format date helper
	 */
	function formatDate(dateString) {
		if (!dateString) return 'N/A';
		const date = new Date(dateString);
		return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
	}

})(jQuery);

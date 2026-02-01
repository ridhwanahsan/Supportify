/**
 * Tickets JavaScript for Supportify
 *
 * Handles ticket submission and listing
 *
 * @package Supportify
 * @since   1.0.0
 */

(function ($) {
    'use strict';

    $(document).ready(function () {
        // Tab switching
        $('.supportify-tab-button').on('click', function () {
            const tab = $(this).data('tab');

            $('.supportify-tab-button').removeClass('active');
            $(this).addClass('active');

            $('.supportify-tab-content').hide();

            if (tab === 'submit') {
                $('#supportify-submit-tab').show();
            } else if (tab === 'my-tickets') {
                $('#supportify-my-tickets-tab').show();
                loadUserTickets();
            }
        });

        // Ticket form submission
        $('#supportify-ticket-form').on('submit', function (e) {
            e.preventDefault();
            submitTicket();
        });
    });

    /**
     * Submit ticket
     */
    function submitTicket() {
        const $form = $('#supportify-ticket-form');
        const $response = $('#supportify-ticket-response');
        const $submit = $form.find('button[type="submit"]');

        // Get form data
        const data = {
            action: 'supportify_create_ticket',
            nonce: supportifyTickets.nonce,
            subject: $('#ticket-subject').val(),
            priority: $('#ticket-priority').val(),
            message: $('#ticket-message').val()
        };

        // Disable submit button
        $submit.prop('disabled', true).text('Submitting...');
        $response.removeClass('success error').hide();

        $.ajax({
            url: supportifyTickets.ajax_url,
            type: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    $response.addClass('success').html('✓ ' + response.data.message).show();
                    $form[0].reset();

                    // Switch to my tickets tab after 1 second
                    setTimeout(function () {
                        $('.supportify-tab-button[data-tab="my-tickets"]').click();
                    }, 1000);
                } else {
                    $response.addClass('error').html('✗ ' + response.data.message).show();
                }
            },
            error: function () {
                $response.addClass('error').html('✗ Failed to submit ticket. Please try again.').show();
            },
            complete: function () {
                $submit.prop('disabled', false).text('Submit Ticket');
            }
        });
    }

    /**
     * Load user tickets
     */
    function loadUserTickets() {
        const $list = $('#supportify-tickets-list');

        $list.html('<p class="loading">Loading tickets...</p>');

        $.ajax({
            url: supportifyTickets.ajax_url,
            type: 'POST',
            data: {
                action: 'supportify_get_tickets',
                nonce: supportifyTickets.nonce
            },
            success: function (response) {
                if (response.success && response.data.tickets) {
                    renderTickets(response.data.tickets);
                } else {
                    $list.html('<p>No tickets found.</p>');
                }
            },
            error: function () {
                $list.html('<p>Error loading tickets.</p>');
            }
        });
    }

    /**
     * Render tickets
     */
    function renderTickets(tickets) {
        const template = $('#tmpl-supportify-ticket-item').html();
        const $list = $('#supportify-tickets-list');

        $list.empty();

        if (tickets.length === 0) {
            $list.html('<p>No tickets found. <a href="#" class="supportify-tab-button" data-tab="submit">Create your first ticket</a>.</p>');
            return;
        }

        tickets.forEach(function (ticket) {
            const html = template
                .replace(/{{ data.id }}/g, ticket.id)
                .replace(/{{ data.subject }}/g, escapeHtml(ticket.subject))
                .replace(/{{ data.status }}/g, ticket.status)
                .replace(/{{ data.priority }}/g, ticket.priority)
                .replace(/{{ data.created_at }}/g, formatDate(ticket.created_at));

            $list.append(html);
        });

        // Handle ticket click
        $('.supportify-ticket-item').on('click', function () {
            const ticketId = $(this).data('ticket-id');
            viewTicket(ticketId);
        });
    }

    /**
     * View ticket details (placeholder)
     */
    function viewTicket(ticketId) {
        // In a full implementation, this would open a modal or navigate to ticket detail page
        console.log('View ticket:', ticketId);
        alert('Ticket detail view would open here. Ticket ID: ' + ticketId);
    }

    /**
     * Format date
     */
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
    }

    /**
     * Escape HTML
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

})(jQuery);

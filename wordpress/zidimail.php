<?php
/**
 * ZidiMail — WordPress integration
 * Docs: https://zidimails.com/docs
 *
 * Add to your theme's functions.php or a custom plugin.
 * Store your API key in wp-config.php:
 *   define('ZIDIMAIL_API_KEY', 'zm_live_your_api_key_here');
 *   define('ZIDIMAIL_FROM',    'hello@yourdomain.com');
 */

if (! defined('ABSPATH')) exit;

/**
 * Send a transactional email via ZidiMail.
 *
 * @param  string      $to       Recipient email
 * @param  string      $subject  Subject line
 * @param  string      $html     HTML body
 * @param  string|null $text     Plain-text fallback
 * @param  string|null $from     Sender (defaults to ZIDIMAIL_FROM)
 * @param  string|null $reply_to Reply-to address
 * @return array|WP_Error
 */
function zidimail_send(
    string $to,
    string $subject,
    string $html,
    ?string $text = null,
    ?string $from = null,
    ?string $reply_to = null
): array|\WP_Error {
    $payload = array_filter([
        'from'    => $from ?? ZIDIMAIL_FROM,
        'to'      => $to,
        'subject' => $subject,
        'html'    => $html,
        'text'    => $text,
        'replyTo' => $reply_to,
    ]);

    $response = wp_remote_post('https://api.zidimails.com/v1/emails', [
        'timeout' => 10,
        'headers' => [
            'Authorization' => 'Bearer ' . ZIDIMAIL_API_KEY,
            'Content-Type'  => 'application/json',
        ],
        'body' => wp_json_encode($payload),
    ]);

    if (is_wp_error($response)) {
        return $response;
    }

    $code = wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);

    if ($code < 200 || $code >= 300) {
        return new \WP_Error(
            'zidimail_error',
            $body['message'] ?? "ZidiMail returned HTTP $code"
        );
    }

    return $body; // ['id' => 'email_01j...', 'status' => 'queued']
}

// ── Example 1: Contact Form 7 — send from your domain ─────────────────────
// Replace the default wp_mail() contact notification

add_action('wpcf7_mail_sent', function ($contact_form) {
    $submission = WPCF7_Submission::get_instance();
    if (! $submission) return;

    $data    = $submission->get_posted_data();
    $name    = sanitize_text_field($data['your-name']    ?? '');
    $email   = sanitize_email($data['your-email']        ?? '');
    $message = sanitize_textarea_field($data['your-message'] ?? '');

    zidimail_send(
        to:       get_option('admin_email'),
        subject:  "New contact form message from $name",
        html:     "<p><strong>Name:</strong> $name</p>
                   <p><strong>Email:</strong> $email</p>
                   <p><strong>Message:</strong></p>
                   <p>" . nl2br(esc_html($message)) . "</p>",
        text:     "Name: $name\nEmail: $email\nMessage:\n$message",
        reply_to: $email,
    );
});

// ── Example 2: WooCommerce — order confirmation from your domain ───────────

add_action('woocommerce_order_status_processing', function ($order_id) {
    $order = wc_get_order($order_id);
    if (! $order) return;

    $customer_email = $order->get_billing_email();
    $customer_name  = $order->get_billing_first_name();
    $order_number   = $order->get_order_number();
    $order_total    = $order->get_formatted_order_total();

    zidimail_send(
        to:      $customer_email,
        subject: "Order #$order_number confirmed — $order_total",
        html:    "<h2>Thank you, $customer_name!</h2>
                  <p>Your order <strong>#$order_number</strong> has been received and is being processed.</p>
                  <p>Total: <strong>$order_total</strong></p>
                  <p><a href='" . esc_url($order->get_view_order_url()) . "'>View your order →</a></p>",
        text:    "Thank you, $customer_name! Order #$order_number confirmed. Total: $order_total.",
        from:    'orders@yourdomain.com',
    );
}, 10, 1);

// ── Example 3: New user registration ──────────────────────────────────────

add_action('user_register', function ($user_id) {
    $user = get_userdata($user_id);
    if (! $user) return;

    zidimail_send(
        to:      $user->user_email,
        subject: 'Welcome to ' . get_bloginfo('name'),
        html:    "<h1>Welcome, {$user->display_name}!</h1>
                  <p>Your account is ready. <a href='" . esc_url(wp_login_url()) . "'>Log in here →</a></p>",
        text:    "Welcome, {$user->display_name}! Log in at " . wp_login_url(),
    );
});

<?php
// ZidiMail — PHP example
// Docs: https://zidimails.com/docs
// Sign up free: https://zidimails.com/register

define('ZIDIMAIL_API_KEY', getenv('ZIDIMAIL_API_KEY')); // zm_live_...
define('ZIDIMAIL_API_URL', 'https://api.zidimails.com/v1/emails');

/**
 * Send a transactional email via ZidiMail.
 *
 * @param string      $from     Verified sender address
 * @param string      $to       Recipient email
 * @param string      $subject  Subject line
 * @param string      $html     HTML body
 * @param string|null $text     Plain-text fallback (recommended)
 * @param string|null $replyTo  Reply-to address
 * @return array{id: string, status: string}
 * @throws RuntimeException on API error
 */
function zidimail_send(
    string $from,
    string $to,
    string $subject,
    string $html,
    ?string $text = null,
    ?string $replyTo = null
): array {
    $payload = array_filter([
        'from'    => $from,
        'to'      => $to,
        'subject' => $subject,
        'html'    => $html,
        'text'    => $text,
        'replyTo' => $replyTo,
    ]);

    $ch = curl_init(ZIDIMAIL_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . ZIDIMAIL_API_KEY,
            'Content-Type: application/json',
        ],
        CURLOPT_TIMEOUT        => 10,
    ]);

    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status < 200 || $status >= 300) {
        $error = json_decode($body, true);
        throw new RuntimeException(
            'ZidiMail error ' . $status . ': ' . ($error['message'] ?? $body)
        );
    }

    return json_decode($body, true);
}

// --- Usage examples ---

// 1. Booking confirmation
$result = zidimail_send(
    from:    'bookings@yourdomain.com',
    to:      'customer@example.com',
    subject: 'Your booking is confirmed',
    html:    '<p>Hi Jane, your booking for <strong>Saturday 28 June</strong> is confirmed!</p>',
    text:    'Hi Jane, your booking for Saturday 28 June is confirmed!'
);
echo 'Sent: ' . $result['id'] . PHP_EOL;

// 2. Invoice
$result = zidimail_send(
    from:    'billing@yourdomain.com',
    to:      'client@example.com',
    subject: 'Invoice #1042 — $250.00',
    html:    '<p>Your invoice of <strong>$250.00</strong> is due on 30 June. Thank you!</p>',
    text:    'Your invoice of $250.00 is due on 30 June. Thank you!'
);
echo 'Sent: ' . $result['id'] . PHP_EOL;

// 3. Password reset
$token = bin2hex(random_bytes(32));
$result = zidimail_send(
    from:    'security@yourdomain.com',
    to:      'user@example.com',
    subject: 'Reset your password',
    html:    '<p>Click <a href="https://yourdomain.com/reset?token=' . htmlspecialchars($token) . '">here</a> to reset your password. This link expires in 1 hour.</p>',
    replyTo: 'support@yourdomain.com'
);
echo 'Sent: ' . $result['id'] . PHP_EOL;

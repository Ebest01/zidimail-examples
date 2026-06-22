// ZidiMail — Node.js example
// Docs: https://zidimails.com/docs
// Sign up free: https://zidimails.com/register

const ZIDIMAIL_API_KEY = process.env.ZIDIMAIL_API_KEY; // zm_live_...
const ZIDIMAIL_API_URL = 'https://api.zidimails.com/v1/emails';

/**
 * Send a transactional email via ZidiMail.
 *
 * @param {object} options
 * @param {string} options.from      - Verified sender address, e.g. "hello@yourdomain.com"
 * @param {string} options.to        - Recipient email address
 * @param {string} options.subject   - Email subject line
 * @param {string} options.html      - HTML body
 * @param {string} [options.text]    - Plain-text fallback (recommended)
 * @param {string} [options.replyTo] - Reply-to address
 */
async function sendEmail({ from, to, subject, html, text, replyTo }) {
  const response = await fetch(ZIDIMAIL_API_URL, {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${ZIDIMAIL_API_KEY}`,
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ from, to, subject, html, text, replyTo }),
  });

  if (!response.ok) {
    const error = await response.json().catch(() => ({}));
    throw new Error(`ZidiMail error ${response.status}: ${error.message ?? response.statusText}`);
  }

  return response.json(); // { id, status }
}

// --- Usage examples ---

// 1. Booking confirmation
await sendEmail({
  from: 'bookings@yourdomain.com',
  to: 'customer@example.com',
  subject: 'Your booking is confirmed',
  html: '<p>Hi Jane, your booking for <strong>Saturday 28 June at 2pm</strong> is confirmed. See you then!</p>',
  text: 'Hi Jane, your booking for Saturday 28 June at 2pm is confirmed. See you then!',
});

// 2. Password reset
await sendEmail({
  from: 'security@yourdomain.com',
  to: 'user@example.com',
  subject: 'Reset your password',
  html: '<p>Click <a href="https://yourdomain.com/reset?token=abc123">here</a> to reset your password. This link expires in 1 hour.</p>',
  replyTo: 'support@yourdomain.com',
});

// 3. Invoice / receipt
await sendEmail({
  from: 'billing@yourdomain.com',
  to: 'client@example.com',
  subject: 'Invoice #1042 — $250.00',
  html: '<p>Your invoice of <strong>$250.00</strong> is attached. Thank you for your business.</p>',
  text: 'Your invoice of $250.00 is attached. Thank you for your business.',
});

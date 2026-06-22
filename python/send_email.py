# ZidiMail — Python example
# Docs: https://zidimails.com/docs
# Sign up free: https://zidimails.com/register
#
# Requirements: pip install requests

import os
import requests

ZIDIMAIL_API_KEY = os.environ["ZIDIMAIL_API_KEY"]  # zm_live_...
ZIDIMAIL_API_URL = "https://api.zidimails.com/v1/emails"


def send_email(
    *,
    from_address: str,
    to: str,
    subject: str,
    html: str,
    text: str | None = None,
    reply_to: str | None = None,
) -> dict:
    """
    Send a transactional email via ZidiMail.

    Args:
        from_address: Verified sender, e.g. "hello@yourdomain.com"
        to:           Recipient email address
        subject:      Email subject line
        html:         HTML body
        text:         Plain-text fallback (recommended)
        reply_to:     Optional reply-to address

    Returns:
        dict with keys: id, status
    """
    payload = {
        "from": from_address,
        "to": to,
        "subject": subject,
        "html": html,
    }
    if text:
        payload["text"] = text
    if reply_to:
        payload["replyTo"] = reply_to

    response = requests.post(
        ZIDIMAIL_API_URL,
        json=payload,
        headers={"Authorization": f"Bearer {ZIDIMAIL_API_KEY}"},
        timeout=10,
    )
    response.raise_for_status()
    return response.json()  # {"id": "email_01j...", "status": "queued"}


# --- Usage examples ---

if __name__ == "__main__":
    # 1. Booking confirmation
    result = send_email(
        from_address="bookings@yourdomain.com",
        to="customer@example.com",
        subject="Your booking is confirmed",
        html="<p>Hi Jane, your booking for <strong>Saturday 28 June</strong> is confirmed!</p>",
        text="Hi Jane, your booking for Saturday 28 June is confirmed!",
    )
    print("Sent:", result["id"])

    # 2. Password reset
    result = send_email(
        from_address="security@yourdomain.com",
        to="user@example.com",
        subject="Reset your password",
        html='<p>Click <a href="https://yourdomain.com/reset?token=abc123">here</a> to reset your password. Expires in 1 hour.</p>',
        reply_to="support@yourdomain.com",
    )
    print("Sent:", result["id"])

    # 3. Welcome email
    result = send_email(
        from_address="hello@yourdomain.com",
        to="newuser@example.com",
        subject="Welcome to YourBusiness",
        html="<h1>Welcome!</h1><p>Your account is ready. <a href='https://yourdomain.com/login'>Log in here</a>.</p>",
        text="Welcome! Your account is ready. Log in at https://yourdomain.com/login",
    )
    print("Sent:", result["id"])

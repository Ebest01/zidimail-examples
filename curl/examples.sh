#!/usr/bin/env bash
# ZidiMail — cURL examples
# Docs: https://zidimails.com/docs
# Sign up free: https://zidimails.com/register

export ZIDIMAIL_API_KEY="zm_live_your_api_key_here"
export ZIDIMAIL_FROM="hello@yourdomain.com"

# ── 1. Simple email ────────────────────────────────────────────────────────

curl -s -X POST https://api.zidimails.com/v1/emails \
  -H "Authorization: Bearer $ZIDIMAIL_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "from": "'"$ZIDIMAIL_FROM"'",
    "to": "customer@example.com",
    "subject": "Your booking is confirmed",
    "html": "<p>Hi Jane, your booking for <strong>Saturday 28 June</strong> is confirmed!</p>",
    "text": "Hi Jane, your booking for Saturday 28 June is confirmed!"
  }' | jq .

# ── 2. Password reset ──────────────────────────────────────────────────────

curl -s -X POST https://api.zidimails.com/v1/emails \
  -H "Authorization: Bearer $ZIDIMAIL_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "from": "security@yourdomain.com",
    "to": "user@example.com",
    "subject": "Reset your password",
    "html": "<p>Click <a href=\"https://yourdomain.com/reset?token=abc123\">here</a> to reset your password. Expires in 1 hour.</p>",
    "replyTo": "support@yourdomain.com"
  }' | jq .

# ── 3. Multiple recipients ─────────────────────────────────────────────────

curl -s -X POST https://api.zidimails.com/v1/emails \
  -H "Authorization: Bearer $ZIDIMAIL_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "from": "'"$ZIDIMAIL_FROM"'",
    "to": ["alice@example.com", "bob@example.com"],
    "subject": "Team meeting reminder",
    "html": "<p>Reminder: team standup today at 10am.</p>",
    "text": "Reminder: team standup today at 10am."
  }' | jq .

# ── 4. List sent emails ────────────────────────────────────────────────────

curl -s https://api.zidimails.com/v1/emails \
  -H "Authorization: Bearer $ZIDIMAIL_API_KEY" | jq .

# ── 5. Get a specific email by ID ──────────────────────────────────────────

curl -s https://api.zidimails.com/v1/emails/email_01j_your_email_id \
  -H "Authorization: Bearer $ZIDIMAIL_API_KEY" | jq .

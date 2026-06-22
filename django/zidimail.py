# ZidiMail — Django example
# Docs: https://zidimails.com/docs
# Sign up free: https://zidimails.com/register
#
# Add to settings.py:
#   ZIDIMAIL_API_KEY = env("ZIDIMAIL_API_KEY")
#   ZIDIMAIL_FROM = "hello@yourdomain.com"

import logging
from typing import Optional

import requests
from django.conf import settings

logger = logging.getLogger(__name__)

ZIDIMAIL_API_URL = "https://api.zidimails.com/v1/emails"


def send_email(
    *,
    to: str,
    subject: str,
    html: str,
    from_address: Optional[str] = None,
    text: Optional[str] = None,
    reply_to: Optional[str] = None,
) -> dict:
    """
    Send a transactional email via ZidiMail.

    Args:
        to:           Recipient email address
        subject:      Email subject line
        html:         HTML body
        from_address: Sender (defaults to settings.ZIDIMAIL_FROM)
        text:         Plain-text fallback (recommended)
        reply_to:     Optional reply-to address

    Returns:
        dict with keys: id, status
    """
    payload = {
        "from": from_address or settings.ZIDIMAIL_FROM,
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
        headers={"Authorization": f"Bearer {settings.ZIDIMAIL_API_KEY}"},
        timeout=10,
    )
    response.raise_for_status()
    result = response.json()
    logger.info("ZidiMail sent: %s to %s", result.get("id"), to)
    return result


# ── Django signal example — send welcome email on user registration ─────────

from django.contrib.auth import get_user_model
from django.db.models.signals import post_save
from django.dispatch import receiver

User = get_user_model()


@receiver(post_save, sender=User)
def send_welcome_email(sender, instance, created, **kwargs):
    if not created:
        return
    try:
        send_email(
            to=instance.email,
            subject=f"Welcome to YourBusiness, {instance.first_name or instance.username}!",
            html=f"""
                <h1>Welcome!</h1>
                <p>Hi {instance.first_name or instance.username}, your account is ready.</p>
                <p><a href="https://yourdomain.com/dashboard">Go to your dashboard →</a></p>
            """,
            text=f"Hi {instance.first_name or instance.username}, welcome! Your account is ready at https://yourdomain.com/dashboard",
        )
    except Exception:
        logger.exception("Failed to send welcome email to %s", instance.email)


# ── Password reset view example ────────────────────────────────────────────

from django.http import JsonResponse
from django.views.decorators.http import require_POST
import json
import secrets


@require_POST
def request_password_reset(request):
    data = json.loads(request.body)
    email = data.get("email", "").strip().lower()

    try:
        user = User.objects.get(email=email)
    except User.DoesNotExist:
        # Don't reveal whether the email exists
        return JsonResponse({"ok": True})

    token = secrets.token_urlsafe(32)
    # TODO: store token in your reset model / cache

    send_email(
        to=user.email,
        subject="Reset your password",
        from_address="security@yourdomain.com",
        html=f"""
            <p>We received a request to reset your password.</p>
            <p><a href="https://yourdomain.com/reset?token={token}"
               style="background:#2563eb;color:#fff;padding:10px 20px;border-radius:6px;text-decoration:none;display:inline-block;">
               Reset password
            </a></p>
            <p style="color:#6b7280;font-size:12px;">This link expires in 1 hour.</p>
        """,
        text=f"Reset your password: https://yourdomain.com/reset?token={token}\nExpires in 1 hour.",
    )

    return JsonResponse({"ok": True})

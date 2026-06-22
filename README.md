# ZidiMail Examples

Code examples for sending transactional email with [ZidiMail](https://zidimails.com) — the free transactional email API that sends from your own domain.

## What is ZidiMail?

ZidiMail lets businesses send customer-facing emails (invoices, booking confirmations, password resets, receipts, alerts) from their own domain — like `hello@yourbusiness.com` — instead of a generic Gmail address.

- **Free plan:** 3,000 emails/month, no credit card required
- **Your domain:** Emails come from `you@yourdomain.com`, not a shared domain
- **Auto-configured:** SPF, DKIM, and DMARC set up during onboarding
- **REST API + SMTP:** Works with any language or framework
- **Replies go to your inbox:** Keep using Gmail or Outlook for replies

## Quick start

1. [Create a free account](https://zidimails.com/register)
2. Add and verify your sending domain
3. Create an API key
4. Send your first email using the example below

## Base URL

```
https://api.zidimails.com
```

## Authentication

All API requests require a `Bearer` token:

```
Authorization: Bearer zm_live_your_api_key_here
```

## Minimal example (cURL)

```bash
curl -X POST https://api.zidimails.com/v1/emails \
  -H "Authorization: Bearer zm_live_your_api_key_here" \
  -H "Content-Type: application/json" \
  -d '{
    "from": "hello@yourdomain.com",
    "to": "customer@example.com",
    "subject": "Your booking is confirmed",
    "html": "<p>Thanks for booking with us. See you soon!</p>"
  }'
```

## Examples by language / framework

| Language / Framework | Directory |
|---|---|
| Node.js (fetch) | [nodejs/](./nodejs/) |
| Python (requests) | [python/](./python/) |
| PHP (cURL) | [php/](./php/) |
| Laravel | [laravel/](./laravel/) |
| Django | [django/](./django/) |
| Next.js App Router | [nextjs/](./nextjs/) |
| WordPress | [wordpress/](./wordpress/) |
| Go | [go/](./go/) |
| Ruby | [ruby/](./ruby/) |
| cURL scripts | [curl/](./curl/) |

## API response

```json
{
  "id": "email_01j...",
  "status": "queued"
}
```

## Common use cases

- Password reset emails
- Booking and reservation confirmations
- Order receipts and invoices
- Contact form notifications
- Welcome emails
- Account verification
- Security alerts and login codes
- Shipping and delivery updates

## Links

- [Documentation](https://zidimails.com/docs)
- [Pricing](https://zidimails.com/pricing)
- [Dashboard](https://zidimails.com)
- [Support](mailto:support@zidimails.com)

## License

MIT

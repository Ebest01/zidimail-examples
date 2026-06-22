# ZidiMail — Node.js

Send transactional email from your own domain using Node.js (no dependencies required — uses the native `fetch` API available in Node 18+).

## Setup

```bash
export ZIDIMAIL_API_KEY=zm_live_your_api_key_here
```

## JavaScript

```js
const response = await fetch('https://api.zidimails.com/v1/emails', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${process.env.ZIDIMAIL_API_KEY}`,
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    from: 'hello@yourdomain.com',
    to: 'customer@example.com',
    subject: 'Your booking is confirmed',
    html: '<p>Thanks for booking. See you soon!</p>',
    text: 'Thanks for booking. See you soon!',
  }),
});

const data = await response.json();
console.log(data.id); // email_01j...
```

## TypeScript

See [send-email.ts](./send-email.ts) for a fully typed wrapper with error handling.

## Node version

Requires Node 18+ for native `fetch`. On older versions, use `node-fetch`:

```bash
npm install node-fetch
```

```js
import fetch from 'node-fetch';
```

## Files

- `send-email.js` — JavaScript examples (booking, password reset, invoice)
- `send-email.ts` — TypeScript wrapper with types

## More examples

- [Python](../python/)
- [Next.js App Router](../nextjs/)
- [Laravel](../laravel/)

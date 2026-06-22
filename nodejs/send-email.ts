// ZidiMail — Node.js / TypeScript example
// Docs: https://zidimails.com/docs

const ZIDIMAIL_API_KEY = process.env.ZIDIMAIL_API_KEY!;
const ZIDIMAIL_API_URL = 'https://api.zidimails.com/v1/emails';

interface SendEmailOptions {
  from: string;
  to: string | string[];
  subject: string;
  html: string;
  text?: string;
  replyTo?: string;
  cc?: string | string[];
  bcc?: string | string[];
}

interface SendEmailResult {
  id: string;
  status: 'queued' | 'sent';
}

export async function sendEmail(options: SendEmailOptions): Promise<SendEmailResult> {
  const response = await fetch(ZIDIMAIL_API_URL, {
    method: 'POST',
    headers: {
      Authorization: `Bearer ${ZIDIMAIL_API_KEY}`,
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(options),
  });

  if (!response.ok) {
    const error = await response.json().catch(() => ({})) as { message?: string };
    throw new Error(`ZidiMail error ${response.status}: ${error.message ?? response.statusText}`);
  }

  return response.json() as Promise<SendEmailResult>;
}

// --- Usage ---

const result = await sendEmail({
  from: 'hello@yourdomain.com',
  to: 'customer@example.com',
  subject: 'Welcome to our service',
  html: '<h1>Welcome!</h1><p>Thanks for signing up. Your account is ready.</p>',
  text: 'Welcome! Thanks for signing up. Your account is ready.',
});

console.log('Sent:', result.id);

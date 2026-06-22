// ZidiMail — Next.js App Router example
// Place this file at: app/api/send-email/route.ts
// Docs: https://zidimails.com/docs

import { NextRequest, NextResponse } from 'next/server'

const ZIDIMAIL_API_KEY = process.env.ZIDIMAIL_API_KEY!
const ZIDIMAIL_API_URL = 'https://api.zidimails.com/v1/emails'

// ── Reusable helper ────────────────────────────────────────────────────────

export async function sendEmail({
  from,
  to,
  subject,
  html,
  text,
  replyTo,
}: {
  from: string
  to: string | string[]
  subject: string
  html: string
  text?: string
  replyTo?: string
}) {
  const res = await fetch(ZIDIMAIL_API_URL, {
    method: 'POST',
    headers: {
      Authorization: `Bearer ${ZIDIMAIL_API_KEY}`,
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ from, to, subject, html, text, replyTo }),
  })

  if (!res.ok) {
    const error = await res.json().catch(() => ({})) as { message?: string }
    throw new Error(`ZidiMail ${res.status}: ${error.message ?? res.statusText}`)
  }

  return res.json() as Promise<{ id: string; status: string }>
}

// ── Route handler — contact form example ──────────────────────────────────

export async function POST(req: NextRequest) {
  const { name, email, message } = await req.json()

  if (!name || !email || !message) {
    return NextResponse.json({ error: 'Missing required fields' }, { status: 400 })
  }

  await sendEmail({
    from: 'hello@yourdomain.com',
    to: 'you@yourdomain.com',
    replyTo: email,
    subject: `New message from ${name}`,
    html: `
      <p><strong>Name:</strong> ${name}</p>
      <p><strong>Email:</strong> ${email}</p>
      <p><strong>Message:</strong></p>
      <p>${message.replace(/\n/g, '<br>')}</p>
    `,
    text: `Name: ${name}\nEmail: ${email}\nMessage:\n${message}`,
  })

  return NextResponse.json({ ok: true })
}

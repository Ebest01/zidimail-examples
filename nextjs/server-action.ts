// ZidiMail — Next.js Server Action example
// Docs: https://zidimails.com/docs

'use server'

import { sendEmail } from './route'

// ── Password reset server action ───────────────────────────────────────────

export async function sendPasswordResetEmail(userEmail: string, resetToken: string) {
  const resetUrl = `${process.env.NEXT_PUBLIC_BASE_URL}/reset-password?token=${resetToken}`

  await sendEmail({
    from: 'security@yourdomain.com',
    to: userEmail,
    subject: 'Reset your password',
    html: `
      <p>We received a request to reset your password.</p>
      <p><a href="${resetUrl}" style="background:#2563eb;color:#fff;padding:10px 20px;border-radius:6px;text-decoration:none;display:inline-block;">Reset password</a></p>
      <p style="color:#6b7280;font-size:12px;">This link expires in 1 hour. If you didn't request this, you can ignore this email.</p>
    `,
    text: `Reset your password: ${resetUrl}\n\nThis link expires in 1 hour.`,
  })
}

// ── Welcome email server action ────────────────────────────────────────────

export async function sendWelcomeEmail(userEmail: string, userName: string) {
  await sendEmail({
    from: 'hello@yourdomain.com',
    to: userEmail,
    subject: `Welcome to YourBusiness, ${userName}!`,
    html: `
      <h1>Welcome, ${userName}!</h1>
      <p>Your account is ready. Here's how to get started:</p>
      <ol>
        <li>Complete your profile</li>
        <li>Explore the dashboard</li>
        <li>Send your first email</li>
      </ol>
      <p><a href="${process.env.NEXT_PUBLIC_BASE_URL}/dashboard">Go to dashboard →</a></p>
    `,
    text: `Welcome, ${userName}! Your account is ready. Visit ${process.env.NEXT_PUBLIC_BASE_URL}/dashboard to get started.`,
  })
}

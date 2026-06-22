# ZidiMail — Ruby example
# Docs: https://zidimails.com/docs
# Sign up free: https://zidimails.com/register
#
# No gems required — uses Ruby's built-in Net::HTTP

require 'net/http'
require 'uri'
require 'json'

ZIDIMAIL_API_KEY = ENV.fetch('ZIDIMAIL_API_KEY')
ZIDIMAIL_API_URL = URI('https://api.zidimails.com/v1/emails')

# Send a transactional email via ZidiMail.
#
# @param from [String] Verified sender address
# @param to [String] Recipient email
# @param subject [String] Subject line
# @param html [String] HTML body
# @param text [String, nil] Plain-text fallback
# @param reply_to [String, nil] Reply-to address
# @return [Hash] { "id" => "email_01j...", "status" => "queued" }
def zidimail_send(from:, to:, subject:, html:, text: nil, reply_to: nil)
  payload = { from: from, to: to, subject: subject, html: html }
  payload[:text]    = text      if text
  payload[:replyTo] = reply_to  if reply_to

  http = Net::HTTP.new(ZIDIMAIL_API_URL.host, ZIDIMAIL_API_URL.port)
  http.use_ssl = true
  http.open_timeout = 5
  http.read_timeout = 10

  request = Net::HTTP::Post.new(ZIDIMAIL_API_URL.path)
  request['Authorization'] = "Bearer #{ZIDIMAIL_API_KEY}"
  request['Content-Type']  = 'application/json'
  request.body = payload.to_json

  response = http.request(request)

  unless (200..299).cover?(response.code.to_i)
    error = JSON.parse(response.body) rescue {}
    raise "ZidiMail error #{response.code}: #{error['message'] || response.body}"
  end

  JSON.parse(response.body)
end

# --- Usage examples ---

# 1. Booking confirmation
result = zidimail_send(
  from:    'bookings@yourdomain.com',
  to:      'customer@example.com',
  subject: 'Your booking is confirmed',
  html:    '<p>Hi Jane, your booking for <strong>Saturday 28 June</strong> is confirmed!</p>',
  text:    'Hi Jane, your booking for Saturday 28 June is confirmed!'
)
puts "Sent: #{result['id']}"

# 2. Password reset
result = zidimail_send(
  from:     'security@yourdomain.com',
  to:       'user@example.com',
  subject:  'Reset your password',
  html:     '<p>Click <a href="https://yourdomain.com/reset?token=abc123">here</a> to reset your password. Expires in 1 hour.</p>',
  reply_to: 'support@yourdomain.com'
)
puts "Sent: #{result['id']}"

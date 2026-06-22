<?php
// ZidiMail — Laravel example
// Docs: https://zidimails.com/docs
//
// Add to config/services.php:
//   'zidimail' => ['key' => env('ZIDIMAIL_API_KEY')],
//
// Add to .env:
//   ZIDIMAIL_API_KEY=zm_live_your_api_key_here

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class ZidiMailService
{
    private PendingRequest $client;

    public function __construct()
    {
        $this->client = Http::withToken(config('services.zidimail.key'))
            ->baseUrl('https://api.zidimails.com')
            ->timeout(10)
            ->retry(2, 500);
    }

    /**
     * Send a transactional email.
     *
     * @param  array{from: string, to: string|array, subject: string, html: string, text?: string, replyTo?: string} $data
     * @return array{id: string, status: string}
     */
    public function send(array $data): array
    {
        $response = $this->client->post('/v1/emails', $data);
        $response->throw();
        return $response->json();
    }
}

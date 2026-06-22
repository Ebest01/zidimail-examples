<?php
// ZidiMail — Laravel queued job example
// Docs: https://zidimails.com/docs

namespace App\Jobs;

use App\Services\ZidiMailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendBookingConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(
        private readonly string $customerEmail,
        private readonly string $customerName,
        private readonly string $bookingDate,
        private readonly string $bookingRef,
    ) {}

    public function handle(ZidiMailService $mailer): void
    {
        $mailer->send([
            'from'    => 'bookings@yourdomain.com',
            'to'      => $this->customerEmail,
            'subject' => "Booking confirmed — {$this->bookingRef}",
            'html'    => view('emails.booking-confirmed', [
                'name'    => $this->customerName,
                'date'    => $this->bookingDate,
                'ref'     => $this->bookingRef,
            ])->render(),
            'text'    => "Hi {$this->customerName}, your booking {$this->bookingRef} on {$this->bookingDate} is confirmed.",
        ]);
    }
}

// Dispatch from your controller:
// SendBookingConfirmation::dispatch($email, $name, $date, $ref);

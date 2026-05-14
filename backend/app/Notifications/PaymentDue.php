<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PaymentDue extends Notification implements ShouldQueue
{
    use Queueable;

    protected $invoiceId;

    protected $invoiceNumber;

    protected $amountDue;

    public function __construct($invoiceId, $invoiceNumber, $amountDue)
    {
        $this->invoiceId = $invoiceId;
        $this->invoiceNumber = $invoiceNumber;
        $this->amountDue = $amountDue;
    }

    public function via($notifiable)
    {
        // This project uses a custom 'notifications' table schema instead of Laravel's default 'notifications'
        // But if we want to use standard channels, we'd use 'database' or custom.
        // Given the schema: notifications (id, user_id, type, title, body, data, read_at, created_at)
        // We'll just define the structure so it could be intercepted or saved manually if needed,
        // or we assume it's for standard Laravel broadcasting/mail.
        return ['database']; // Simplified for standard Laravel approach, assuming customization elsewhere if needed.
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'payment_due',
            'title' => 'Payment Due',
            'body' => "Invoice #{$this->invoiceNumber} has a payment of {$this->amountDue} due.",
            'data' => [
                'invoice_id' => $this->invoiceId,
                'amount_due' => $this->amountDue,
            ],
        ];
    }
}

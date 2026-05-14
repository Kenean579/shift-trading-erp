<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class CreditLimitExceeded extends Notification implements ShouldQueue
{
    use Queueable;

    protected $customerId;

    protected $customerName;

    protected $creditLimit;

    protected $currentBalance;

    public function __construct($customerId, $customerName, $creditLimit, $currentBalance)
    {
        $this->customerId = $customerId;
        $this->customerName = $customerName;
        $this->creditLimit = $creditLimit;
        $this->currentBalance = $currentBalance;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'credit_limit_exceeded',
            'title' => 'Credit Limit Exceeded',
            'body' => "Customer {$this->customerName} has exceeded their credit limit of {$this->creditLimit}. Current balance: {$this->currentBalance}.",
            'data' => [
                'customer_id' => $this->customerId,
                'credit_limit' => $this->creditLimit,
                'current_balance' => $this->currentBalance,
            ],
        ];
    }
}

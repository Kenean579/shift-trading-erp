<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TaxDeadline extends Notification implements ShouldQueue
{
    use Queueable;

    protected $taxRuleName;

    protected $dueDate;

    public function __construct($taxRuleName, $dueDate)
    {
        $this->taxRuleName = $taxRuleName;
        $this->dueDate = $dueDate;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'tax_deadline',
            'title' => 'Tax Deadline Approaching',
            'body' => "The deadline for {$this->taxRuleName} is approaching on {$this->dueDate}.",
            'data' => [
                'tax_rule_name' => $this->taxRuleName,
                'due_date' => $this->dueDate,
            ],
        ];
    }
}

<?php

namespace App\Services;

use App\Models\CommissionEarned;
use App\Models\CommissionRule;
use App\Models\Invoice;
use Carbon\Carbon;

class CommissionService
{
    /**
     * Calculate and record commission for an invoice if applicable.
     */
    public function calculateForInvoice(Invoice $invoice): void
    {
        // Must be paid
        if ($invoice->status !== 'paid') {
            return;
        }

        // Get the salesperson
        $salespersonId = $invoice->order ? $invoice->order->salesperson_id : null;
        if (! $salespersonId) {
            return;
        }

        $currentDate = Carbon::now();

        // Find active rules for this user
        $rules = CommissionRule::where('user_id', $salespersonId)
            ->where('is_active', true)
            ->where(function ($q) use ($currentDate) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $currentDate);
            })
            ->where(function ($q) use ($currentDate) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $currentDate);
            })
            ->get();

        foreach ($rules as $rule) {
            $qualifies = true;

            // Basic check for min_target on the invoice amount (could be based on monthly sales instead depending on logic)
            if ($rule->min_target && $invoice->grand_total < $rule->min_target) {
                $qualifies = false;
            }

            if ($qualifies) {
                $commissionAmount = 0;
                if ($rule->type === 'percentage') {
                    $commissionAmount = $invoice->subtotal * ($rule->rate / 100);
                } elseif ($rule->type === 'fixed') {
                    $commissionAmount = $rule->rate;
                }

                if ($commissionAmount > 0) {
                    CommissionEarned::create([
                        'user_id' => $salespersonId,
                        'sales_order_id' => $invoice->order_id,
                        'invoice_id' => $invoice->id,
                        'amount' => $commissionAmount,
                        'currency' => $invoice->currency,
                        'exchange_rate_to_base' => $invoice->exchange_rate_to_base,
                        'status' => 'calculated',
                        'calculated_at' => now(),
                    ]);
                }
            }
        }
    }
}

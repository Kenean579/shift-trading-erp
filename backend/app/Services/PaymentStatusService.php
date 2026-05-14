<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\SupplierInvoice;
use Illuminate\Support\Facades\DB;

class PaymentStatusService
{
    public function recalculateInvoiceStatus(Invoice $invoice): void
    {
        $totalPaidBase = (float) $invoice->payments()
            ->sum(DB::raw('amount * exchange_rate_to_base'));
        $invoiceTotalBase = (float) $invoice->grand_total * (float) $invoice->exchange_rate_to_base;

        $status = 'unpaid';
        if ($totalPaidBase >= $invoiceTotalBase && $invoiceTotalBase > 0) {
            $status = 'paid';
        } elseif ($totalPaidBase > 0) {
            $status = 'partially_paid';
        }

        $invoice->update(['status' => $status]);
    }

    public function recalculateSupplierInvoiceStatus(SupplierInvoice $supplierInvoice): void
    {
        $totalPaidBase = (float) $supplierInvoice->payments()
            ->sum(DB::raw('amount * exchange_rate_to_base'));
        $invoiceTotalBase = (float) $supplierInvoice->grand_total * (float) $supplierInvoice->exchange_rate_to_base;

        $status = 'unpaid';
        if ($totalPaidBase >= $invoiceTotalBase && $invoiceTotalBase > 0) {
            $status = 'paid';
        } elseif ($totalPaidBase > 0) {
            $status = 'partially_paid';
        }

        $supplierInvoice->update(['status' => $status]);
    }
}

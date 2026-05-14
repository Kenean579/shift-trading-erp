<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\TaxRule;
use Carbon\Carbon;

class TaxService
{
    /**
     * Calculate taxes for a given line item.
     *
     * @return array Array of applied taxes with details
     */
    public function calculateTaxes(Product $product, Customer $customer, float $amount): array
    {
        $appliedTaxes = [];
        $currentDate = Carbon::now();

        // Get all active tax rules, ordered by priority
        $rules = TaxRule::where('is_active', true)
            ->where(function ($query) use ($currentDate) {
                $query->whereNull('effective_from')
                    ->orWhere('effective_from', '<=', $currentDate);
            })
            ->where(function ($query) use ($currentDate) {
                $query->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', $currentDate);
            })
            ->orderBy('priority', 'asc')
            ->get();

        $productCategoryIds = $product->categories()->pluck('categories.id')->toArray();

        foreach ($rules as $rule) {
            if ($this->evaluateConditions($rule->conditions, $product, $customer, $productCategoryIds)) {
                $taxAmount = 0;

                if ($rule->tax_type === 'percentage') {
                    $taxAmount = $amount * ($rule->tax_rate / 100);
                } else {
                    // fixed
                    $taxAmount = $rule->tax_rate;
                }

                $appliedTaxes[] = [
                    'tax_rule_id' => $rule->id,
                    'name' => $rule->name,
                    'tax_rate_applied' => $rule->tax_rate,
                    'tax_amount' => round($taxAmount, 2),
                ];
            }
        }

        return $appliedTaxes;
    }

    public function calculateForItem(InvoiceItem $item): array
    {
        $product = $item->product;
        $customer = $item->invoice->customer;
        $amount = $item->line_total;

        return $this->calculateTaxes($product, $customer, (float) $amount);
    }

    /**
     * Evaluates the JSON conditions of a tax rule.
     * Simple evaluation logic for demonstration.
     */
    private function evaluateConditions(array $conditions, Product $product, Customer $customer, array $productCategoryIds): bool
    {
        // Example condition structure:
        // {"customer_country": "US", "product_categories": [1, 2]}
        // If empty, it applies to all.
        if (empty($conditions)) {
            return true;
        }

        if (isset($conditions['customer_country'])) {
            $allowedCountries = is_array($conditions['customer_country'])
                ? $conditions['customer_country']
                : [$conditions['customer_country']];

            if (! in_array($customer->country, $allowedCountries)) {
                return false;
            }
        }

        if (isset($conditions['product_categories']) && is_array($conditions['product_categories'])) {
            $intersect = array_intersect($conditions['product_categories'], $productCategoryIds);
            if (empty($intersect)) {
                return false;
            }
        }

        // Add more conditions as needed (e.g., tax_id presence, etc.)

        return true;
    }
}

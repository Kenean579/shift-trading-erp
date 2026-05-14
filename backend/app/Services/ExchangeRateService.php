<?php

namespace App\Services;

use App\Models\ExchangeRate;
use Carbon\Carbon;

class ExchangeRateService
{
    /**
     * Get exchange rate between two currencies on a specific date.
     * Fallback to the latest available rate if no rate is found for the given date.
     */
    public function getRate(int $fromCurrencyId, int $toCurrencyId, ?Carbon $date = null): ?float
    {
        if ($fromCurrencyId === $toCurrencyId) {
            return 1.0;
        }

        $queryDate = $date ? $date->format('Y-m-d') : Carbon::now()->format('Y-m-d');

        // Try exact match
        $rate = ExchangeRate::where('from_currency_id', $fromCurrencyId)
            ->where('to_currency_id', $toCurrencyId)
            ->where('date', $queryDate)
            ->value('rate');

        if ($rate) {
            return (float) $rate;
        }

        // Fallback to the latest available rate
        $latestRate = ExchangeRate::where('from_currency_id', $fromCurrencyId)
            ->where('to_currency_id', $toCurrencyId)
            ->where('date', '<=', $queryDate)
            ->orderBy('date', 'desc')
            ->value('rate');

        if ($latestRate) {
            return (float) $latestRate;
        }

        // Try inverse mapping if direct mapping not found
        $inverseRate = ExchangeRate::where('from_currency_id', $toCurrencyId)
            ->where('to_currency_id', $fromCurrencyId)
            ->where('date', '<=', $queryDate)
            ->orderBy('date', 'desc')
            ->value('rate');

        if ($inverseRate && $inverseRate > 0) {
            return 1 / (float) $inverseRate;
        }

        return null; // Could not determine exchange rate
    }
}

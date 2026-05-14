<?php

namespace Database\Seeders;

use App\Models\ExchangeRate;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExchangeRatesSeeder extends Seeder
{
    public function run(): void
    {
        $etb = DB::table('currencies')->where('code', 'ETB')->first();
        $usd = DB::table('currencies')->where('code', 'USD')->first();
        $eur = DB::table('currencies')->where('code', 'EUR')->first();
        $kes = DB::table('currencies')->where('code', 'KES')->first();
        $aed = DB::table('currencies')->where('code', 'AED')->first();

        $rates = [
            ['from_currency_id' => $usd->id, 'to_currency_id' => $etb->id, 'rate' => 56.50, 'date' => Carbon::today(), 'source' => 'manual'],
            ['from_currency_id' => $eur->id, 'to_currency_id' => $etb->id, 'rate' => 61.20, 'date' => Carbon::today(), 'source' => 'manual'],
            ['from_currency_id' => $kes->id, 'to_currency_id' => $etb->id, 'rate' => 0.43,  'date' => Carbon::today(), 'source' => 'manual'],
            ['from_currency_id' => $aed->id, 'to_currency_id' => $etb->id, 'rate' => 15.38, 'date' => Carbon::today(), 'source' => 'manual'],
        ];

        foreach ($rates as $rate) {
            ExchangeRate::updateOrCreate([
                'from_currency_id' => $rate['from_currency_id'],
                'to_currency_id' => $rate['to_currency_id'],
                'date' => $rate['date'],
            ], $rate);
        }
    }
}

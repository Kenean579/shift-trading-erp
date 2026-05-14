<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitConversionsSeeder extends Seeder
{
    public function run(): void
    {
        $kg = DB::table('units')->where('name', 'Kilogram')->first();
        $ton = DB::table('units')->where('name', 'Metric Ton')->first();
        $bag = DB::table('units')->where('name', '50kg Bag')->first();

        DB::table('unit_conversions')->upsert([
            ['from_unit_id' => $ton->id,  'to_unit_id' => $kg->id,  'factor' => 1000],
            ['from_unit_id' => $kg->id,   'to_unit_id' => $ton->id, 'factor' => 0.001],
            ['from_unit_id' => $bag->id,  'to_unit_id' => $kg->id,  'factor' => 50],
            ['from_unit_id' => $kg->id,   'to_unit_id' => $bag->id, 'factor' => 0.02],
            ['from_unit_id' => $ton->id,  'to_unit_id' => $bag->id, 'factor' => 20],
            ['from_unit_id' => $bag->id,  'to_unit_id' => $ton->id, 'factor' => 0.05],
        ], ['from_unit_id', 'to_unit_id'], ['factor']);
    }
}

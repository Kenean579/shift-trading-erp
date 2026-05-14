<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SuppliersSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'company_name' => 'ጋሽ ማቲዎስ (Gash Matios Farm)',
                'contact_person' => 'Matios Alemu',
                'email' => 'matios@dagursa.com',
                'phone' => '+251-91-111-2222',
                'address' => 'Dagursa, Gojam',
                'country' => 'ET',
            ],
            [
                'company_name' => 'የዳጉርሳ አርሶ አደሮች (Dagursa Farmers Cooperative)',
                'contact_person' => 'Belay Zeleke',
                'email' => 'coop@dagursa.com',
                'phone' => '+251-92-333-4444',
                'address' => 'Dagursa, Gojam Zone',
                'country' => 'ET',
            ],
            [
                'company_name' => 'የጎጃም ግብርና (Gojam Agriculture Trading)',
                'contact_person' => 'Kebede Molla',
                'email' => 'kebede@gojamagri.com',
                'phone' => '+251-93-555-6666',
                'address' => 'Gojam, Amhara Region',
                'country' => 'ET',
            ],
            [
                'company_name' => 'የባሌ አርሶ አደር (Bale Grain Supplies)',
                'contact_person' => 'Ahmed Hassen',
                'email' => 'ahmed@balegrain.com',
                'phone' => '+251-94-777-8888',
                'address' => 'Bale, Oromia Region',
                'country' => 'ET',
            ],
            [
                'company_name' => 'የአርሲ ስንዴ አቅራቢ (Arsi Wheat Farmers Union)',
                'contact_person' => 'Tadesse Kebede',
                'email' => 'tadesse@arsiwheat.com',
                'phone' => '+251-95-999-0000',
                'address' => 'Arsi, Oromia Region',
                'country' => 'ET',
            ],
        ];

        foreach ($suppliers as $s) {
            $supplier = Supplier::firstOrCreate(
                ['company_name' => $s['company_name']],
                [
                    'contact_person' => $s['contact_person'],
                    'address' => $s['address'],
                    'country' => $s['country'],
                    'currency_preference' => 'ETB',
                ]
            );

            // Add Polymorphic Contacts (Tier-1)
            $supplier->contacts()->firstOrCreate(
                ['type' => 'phone', 'value' => $s['phone']],
                ['label' => 'Main Business Phone', 'is_primary' => true]
            );
            
            $supplier->contacts()->firstOrCreate(
                ['type' => 'email', 'value' => $s['email']],
                ['label' => 'Business Email', 'is_primary' => true]
            );
        }
    }
}

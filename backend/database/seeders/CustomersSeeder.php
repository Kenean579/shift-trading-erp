<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomersSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'company_name' => 'ጆን ኤክስፖርት (John Export Trading)',
                'contact_person' => 'John (Exporter)',
                'email' => 'john@export.com',
                'phone' => '+251-91-555-1234',
                'address' => 'Addis Ababa, Ethiopia',
                'country' => 'ET',
                'currency' => 'USD',
            ],
            [
                'company_name' => 'የአዲስ አበባ ነጋዴ (Addis Grain Wholesale)',
                'contact_person' => 'Solomon Demeke',
                'email' => 'solomon@merkato.com',
                'phone' => '+251-92-555-2345',
                'address' => 'Merkato, Addis Ababa',
                'country' => 'ET',
                'currency' => 'ETB',
            ],
            [
                'company_name' => 'የኬንያ ገዢ (Nairobi Grain Importers Ltd)',
                'contact_person' => 'James Kiprotich',
                'email' => 'james@nairobio.com',
                'phone' => '+254-700-123456',
                'address' => 'Mombasa Road, Nairobi, Kenya',
                'country' => 'KE',
                'currency' => 'USD',
            ],
            [
                'company_name' => 'የጅቡቲ ላኪ (Djibouti Trading Co)',
                'contact_person' => 'Ismail Ahmed',
                'email' => 'ismail@djibouti.com',
                'phone' => '+253-77-123456',
                'address' => 'Djibouti Port, Djibouti',
                'country' => 'DJ',
                'currency' => 'USD',
            ],
            [
                'company_name' => 'አካፋ ነጋዴ (Akafa Local Trading)',
                'contact_person' => 'Girma Tsegaye',
                'email' => 'girma@akafa.com',
                'phone' => '+251-93-555-3456',
                'address' => 'Akafa Market, Addis Ababa',
                'country' => 'ET',
                'currency' => 'ETB',
            ],
        ];

        foreach ($customers as $c) {
            $customer = Customer::firstOrCreate(
                ['company_name' => $c['company_name']],
                [
                    'contact_person' => $c['contact_person'],
                    'address' => $c['address'],
                    'country' => $c['country'],
                    'currency_preference' => $c['currency'],
                ]
            );

            // Add Polymorphic Contacts (Tier-1)
            $customer->contacts()->firstOrCreate(
                ['type' => 'phone', 'value' => $c['phone']],
                ['label' => 'Primary Contact', 'is_primary' => true]
            );
            
            $customer->contacts()->firstOrCreate(
                ['type' => 'email', 'value' => $c['email']],
                ['label' => 'Official Email', 'is_primary' => true]
            );
        }
    }
}

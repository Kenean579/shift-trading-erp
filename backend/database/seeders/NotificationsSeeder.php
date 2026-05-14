<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        if (!$admin) return;

        $notifications = [
            [
                'user_id' => $admin->id,
                'type' => 'low_stock',
                'title' => 'ዝቅተኛ ክምችት - ነጭ ጤፍ',
                'body' => 'ነጭ ጤፍ በክምችት ውስጥ አልቀረም። እባክዎ ግዢ ይፈጽሙ።',
            ],
            [
                'user_id' => $admin->id,
                'type' => 'payment_received',
                'title' => 'ክፍያ ደርሷል - ጆን ኤክስፖርት',
                'body' => '10,000 ዶላር ከጆን ኤክስፖርት ደርሷል።',
            ],
        ];

        foreach ($notifications as $n) {
            Notification::create($n);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\File;
use App\Models\Folder;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class DocumentManagementSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $users = User::all();
        $folders = Folder::all();

        if ($users->isEmpty() || $folders->isEmpty()) {
            return;
        }

        // Create 20 Files in various folders
        for ($i = 0; $i < 20; $i++) {
            $folder = $folders->random();
            $fileName = $faker->word().'.pdf';

            File::create([
                'folder_id' => $folder->id,
                'name' => $fileName,
                'file_path' => 'documents/'.$folder->id.'/'.$fileName,
                'mime_type' => 'application/pdf',
                'size_bytes' => $faker->numberBetween(10000, 5000000),
                'extension' => 'pdf',
                'uploaded_by' => $users->random()->id,
                'description' => $faker->sentence(),
            ]);
        }
    }
}

<?php

namespace Database\Factories;

use App\Models\File;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FileFactory extends Factory
{
    protected $model = File::class;

    public function definition(): array
    {
        return [
            'original_name' => $this->faker->word().'.pdf',
            'stored_path' => 'files/'.$this->faker->sha1().'.pdf',
            'mime_type' => 'application/pdf',
            'size' => $this->faker->numberBetween(1000, 5000),
            'user_id' => User::first()?->id ?? 1,
        ];
    }
}

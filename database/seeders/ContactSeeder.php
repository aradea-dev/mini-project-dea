<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        for ($i = 0; $i < 50; $i++) {
            \App\Models\Contact::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'message' => fake()->paragraph(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

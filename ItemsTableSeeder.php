<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 0; $i < 10; $i++) {
            DB::table('news')->insert([
                'title'       => $faker->sentence(6),
                'author'      => $faker->name,
                'description' => $faker->paragraph(3),
                'views'       => $faker->numberBetween(10, 1000),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
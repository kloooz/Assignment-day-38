<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovieCategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::table('movie_category')->insert([
            [
                'id' => 1, // Pastikan ID ini sesuai dengan yang digunakan di MovieSeeder
                'name' => 'Action',
                'description' => 'Action-packed movies',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Comedy',
                'description' => 'Funny movies',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Drama',
                'description' => 'Dramatic stories',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Horror',
                'description' => 'Scary movies',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Romance',
                'description' => 'Romantic stories',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
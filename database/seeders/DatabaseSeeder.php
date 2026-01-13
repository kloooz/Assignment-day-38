<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Import semua seeder yang dibuat
use Database\Seeders\MovieCategorySeeder;
use Database\Seeders\MovieSeeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            MovieCategorySeeder::class,
            MovieSeeder::class,
            UserSeeder::class,
        ]);
    }
}

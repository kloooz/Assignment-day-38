<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    public function run()
    {
        $movies = [
            ['title'=>'The Adventure Begins','description'=>'An epic journey','rating'=>8.7,'release_year'=>2024,'category_id'=>1,'thumbnail'=>'adventure.jpg'],
            ['title'=>'Laugh Out Loud','description'=>'Comedy movie','rating'=>7.8,'release_year'=>2023,'category_id'=>2,'thumbnail'=>'laugh.jpg'],
            ['title'=>'Tears of Tomorrow','description'=>'Drama','rating'=>8.2,'release_year'=>2022,'category_id'=>3,'thumbnail'=>'tears.jpg'],
            ['title'=>'Haunted Nights','description'=>'Horror','rating'=>6.9,'release_year'=>2025,'category_id'=>4,'thumbnail'=>'haunted.jpg'],
            ['title'=>'Love in Paris','description'=>'Romance','rating'=>8.5,'release_year'=>2021,'category_id'=>5,'thumbnail'=>'loveparis.jpg'],
        ];

        foreach($movies as $movie){
            Movie::create($movie);
        }
    }
}

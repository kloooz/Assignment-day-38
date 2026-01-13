<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            ['name'=>'Alice','email'=>'alice@example.com','password'=>Hash::make('password')],
            ['name'=>'Bob','email'=>'bob@example.com','password'=>Hash::make('password')],
            ['name'=>'Charlie','email'=>'charlie@example.com','password'=>Hash::make('password')],
            ['name'=>'David','email'=>'david@example.com','password'=>Hash::make('password')],
            ['name'=>'Eva','email'=>'eva@example.com','password'=>Hash::make('password')],
        ];

        foreach($users as $user){
            User::create($user);
        }
    }
}

<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('Customers')->insert([
            'name' => "Rashed",
            'email' => "rashed@gmail.com",
            'phone'=> "01571231031",
            'address' => "Dhaka",
            'photo' => "rashed.jpg",
        ]);
    }
}

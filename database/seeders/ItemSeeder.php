<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Item::create(['name'=>'Cappucino','price'=>3.50]);
        \App\Models\Item::create(['name' => 'Latte', 'price' => 4.00]);
        \App\Models\Item::create(['name' => 'Croissant', 'price' => 2.75]); 
    }
}

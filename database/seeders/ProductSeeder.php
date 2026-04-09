<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('Product_Catalog')->insert([
            [
                'Product_Name' => 'Standard Wheelchair',
                'Description' => 'Lightweight foldable wheelchair.',
                'Category' => 'Mobility',
                'Price' => 1200.00,
                'Points_Value' => 150,
                'Stock_Count' => 10,
                'created_at' => now(),
            ],
            [
                'Product_Name' => 'Hospital Grade Sanitizer',
                'Description' => '70% Alcohol 1L bottle.',
                'Category' => 'Sanitization',
                'Price' => 65.00,
                'Points_Value' => 10,
                'Stock_Count' => 50,
                'created_at' => now(),
            ],
            [
                'Product_Name' => 'Digital BP Monitor',
                'Description' => 'Automatic upper arm cuff.',
                'Category' => 'Monitoring',
                'Price' => 450.00,
                'Points_Value' => 50,
                'Stock_Count' => 20,
                'created_at' => now(),
            ]
        ]);
    }
}

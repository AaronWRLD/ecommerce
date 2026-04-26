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
        // This clears any old data so you don't have duplicates
        DB::table('product_catalog')->truncate();

        DB::table('product_catalog')->insert([
            [
                'Product_Name' => 'Titanium Elite Wheelchair',
                'Description' => 'Ultra-lightweight, foldable titanium frame with ergonomic memory foam support.',
                'Category' => 'Mobility',
                'Price' => 3500.00,
                'Points_Value' => 350, // 10% back in loyalty points
                'Stock_Count' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Product_Name' => 'PureGuard Hospital Sanitizer',
                'Description' => 'Professional-grade 70% Isopropyl Alcohol with moisturizing aloe vera (1L).',
                'Category' => 'Sanitization',
                'Price' => 85.00,
                'Points_Value' => 10,
                'Stock_Count' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Product_Name' => 'Precision Cloud BP Monitor',
                'Description' => 'Smart upper arm cuff with Bluetooth syncing and irregular heartbeat detection.',
                'Category' => 'Monitoring',
                'Price' => 650.00,
                'Points_Value' => 65,
                'Stock_Count' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Product_Name' => 'Orthopedic Support Mattress',
                'Description' => 'Pressure-relieving medical air mattress designed for long-term home care.',
                'Category' => 'Bedding',
                'Price' => 4200.00,
                'Points_Value' => 420,
                'Stock_Count' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Product_Name' => 'Electric Adjustable Lift Chair',
                'Description' => 'Premium power lift recliner designed to assist elderly users in standing safely.',
                'Category' => 'Mobility',
                'Price' => 7800.00,
                'Points_Value' => 780,
                'Stock_Count' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}

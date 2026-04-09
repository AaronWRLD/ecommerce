<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Keep your existing ones if you need them, but add this:
            ProductSeeder::class,

            /* GroupSeeder::class,
            UserSeeder::class,
            AddressSeeder::class,
            ShippingSeeder::class,
            AppSeeder::class,
            */
        ]);
    }
}

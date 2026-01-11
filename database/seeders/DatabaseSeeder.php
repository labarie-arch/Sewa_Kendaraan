<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@rental.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone_number' => '081234567890',
        ]);

        // Create Regular User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@rental.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'phone_number' => '081234567891',
        ]);

        // Create Vehicle Types
        $motor = \App\Models\VehicleType::create([
            'name' => 'Motor',
            'slug' => 'motor',
        ]);

        $mobil = \App\Models\VehicleType::create([
            'name' => 'Mobil',
            'slug' => 'mobil',
        ]);

        // Create Sample Vehicles
        \App\Models\Vehicle::create([
            'vehicle_type_id' => $motor->id,
            'name' => 'Honda Beat 2023',
            'plate_number' => 'B 1234 ABC',
            'stock' => 5,
            'daily_price' => 75000,
            'is_active' => true,
        ]);

        \App\Models\Vehicle::create([
            'vehicle_type_id' => $motor->id,
            'name' => 'Yamaha Nmax 2023',
            'plate_number' => 'B 5678 DEF',
            'stock' => 3,
            'daily_price' => 100000,
            'is_active' => true,
        ]);

        \App\Models\Vehicle::create([
            'vehicle_type_id' => $mobil->id,
            'name' => 'Toyota Avanza 2022',
            'plate_number' => 'B 9012 GHI',
            'stock' => 2,
            'daily_price' => 350000,
            'is_active' => true,
        ]);

        \App\Models\Vehicle::create([
            'vehicle_type_id' => $mobil->id,
            'name' => 'Honda Brio 2023',
            'plate_number' => 'B 3456 JKL',
            'stock' => 4,
            'daily_price' => 300000,
            'is_active' => true,
        ]);
    }
}

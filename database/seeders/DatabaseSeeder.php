<?php

namespace Database\Seeders;

use App\Models\User;

use App\Models\Field;
use App\Models\RiceInventory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Budi Owner',
            'email' => 'owner@agri.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Siti Staff',
            'email' => 'staff@agri.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        Field::create([
            'name' => 'Blok A - Padi Ciherang',
            'location' => 'Sektor Utara',
            'size_hectares' => 2.5,
            'status' => 'active',
        ]);

        RiceInventory::create([
            'variety_name' => 'Pandan Wangi',
            'stock_kg' => 1000,
            'price_per_kg' => 15000,
            'last_harvest_date' => now(),
        ]);


    }
}

<?php

namespace Database\Seeders;

use App\Models\Center;
use App\Models\ItemCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create an initial admin login user for testing
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@company.com',
        ]);

        // Define your core centers from your Excel sheets
        $centers = [
            ['code' => 'CTEC', 'name' => 'CTEC Center'],
            ['code' => 'SPS', 'name' => 'SPS Center'],
            ['code' => 'TASNE', 'name' => 'Tasne Center'],
            ['code' => 'AC', 'name' => 'AC Center'],
            ['code' => 'PT', 'name' => 'PT Center'],
            ['code' => 'DR', 'name' => 'DR Center'],
            ['code' => 'TY', 'name' => 'TY Center'],
            ['code' => 'THNAL', 'name' => 'Thnal Center'],
            ['code' => 'KOL', 'name' => 'Kol Center'],
            ['code' => 'KS', 'name' => 'KS Center'],
            ['code' => 'HSB', 'name' => 'HSB Center'],
            ['code' => 'CPV', 'name' => 'CPV Center'],
            ['code' => 'BC', 'name' => 'BC Center'],
            ['code' => 'ROKA', 'name' => 'Roka Center'],
            ['code' => 'KDEI', 'name' => 'Kdei Center'],
            ['code' => 'TEACHERS', 'name' => 'Teachers Division'],
            ['code' => 'PSN', 'name' => 'PSN Center'],
            ['code' => 'BRAVAL', 'name' => 'Braval Center'],
            ['code' => 'NOKOR THOM', 'name' => 'Nokor Thom Center'],
            ['code' => 'KPS', 'name' => 'KPS Center'],
            ['code' => 'CT', 'name' => 'CT Center'],
            ['code' => 'SGT', 'name' => 'SGT Center'],
        ];

        foreach ($centers as $center) {
            Center::create($center);
        }
        $categories = ['Laptops', 'Books', 'Stationery', 'Peripherals'];
        foreach ($categories as $cat) {
            ItemCategory::firstOrCreate(['name' => $cat]);
        }
    }
}

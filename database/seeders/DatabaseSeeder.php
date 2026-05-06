<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Location;
use App\Models\EmergencyRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Run LocationSeeder
        $this->call(LocationSeeder::class);

        $locationIds = Location::whereIn('type', ['union', 'upazila'])->pluck('id')->toArray();

        // 2. Create Admin User
        User::factory()->create([
            'name' => 'Ahsan IT',
            'email' => 'admin@admin.com',
            'phone' => '01712345678',
            'password' => Hash::make('123456'),
            'status' => 1,
            'is_ready' => true,
            'is_admin' => 1,
        ]);

        // 3. Create Donors (5,000 heroes)
        $chunks = 5;
        for ($i = 0; $i < $chunks; $i++) {
            User::factory()
                ->count(1000)
                ->state(function () use ($locationIds) {
                    return ['location_id' => $locationIds[array_rand($locationIds)]];
                })
                ->create();
        }

        // 4. Create Emergency Requests
        EmergencyRequest::factory()->count(20)->create();
        
        // 5. Create Payment Configs (Seed some data for testing)
        \Illuminate\Support\Facades\DB::table('payment_configs')->insert([
            [
                'provider' => 'bkash',
                'credentials' => json_encode(['app_key' => 'xxx', 'app_secret' => 'yyy']),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'provider' => 'nagad',
                'credentials' => json_encode(['merchant_id' => 'xxx', 'public_key' => 'yyy']),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'provider' => 'shurjopay',
                'credentials' => json_encode(['merchant_name' => 'xxx', 'password' => 'yyy']),
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}

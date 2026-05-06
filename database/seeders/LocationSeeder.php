<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        $divisions = ['Dhaka', 'Chittagong', 'Rajshahi', 'Khulna', 'Barisal', 'Sylhet', 'Rangpur', 'Mymensingh'];
        $districtsPerDivision = 8; // 64 total
        $upazilasPerDistrict = 8; // 512 total
        $unionsPerUpazila = 10; // 5120 total
        
        $now = now();

        foreach ($divisions as $divisionName) {
            $divisionId = DB::table('locations')->insertGetId([
                'name' => $divisionName . ' Division',
                'type' => 'division',
                'parent_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            for ($i = 0; $i < $districtsPerDivision; $i++) {
                $districtId = DB::table('locations')->insertGetId([
                    'name' => $faker->city . ' District',
                    'type' => 'district',
                    'parent_id' => $divisionId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                for ($j = 0; $j < $upazilasPerDistrict; $j++) {
                    $upazilaId = DB::table('locations')->insertGetId([
                        'name' => $faker->citySuffix . ' Upazila',
                        'type' => 'upazila',
                        'parent_id' => $districtId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    $unionInserts = [];
                    for ($k = 0; $k < $unionsPerUpazila; $k++) {
                        $unionInserts[] = [
                            'name' => $faker->streetName . ' Union',
                            'type' => 'union',
                            'parent_id' => $upazilaId,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                    DB::table('locations')->insert($unionInserts);
                }
            }
        }
    }
}

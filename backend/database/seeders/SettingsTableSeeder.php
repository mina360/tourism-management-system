<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Setting::updateOrCreate(
        //     ['key' => 'point_value'],
        //     [
        //         'value' => '1',
        //         'description' => 'Point equivalent to how many dollars'
        //     ]
        // );

        Setting::updateOrCreate(
            ['key' => 'dollars_per_point'],
            [
                'value' => '100',
                'description' => 'Point awarded per dollars paid'
            ]
        );

        // Setting::updateOrCreate(
        //     ['key' => 'points_per_rating'],
        //     [
        //         'value' => '1',
        //         'description' => 'Points awarded to the user for rating a trip'
        //     ]
        // );

        // Setting::updateOrCreate(
        //     ['key' => 'booking_cutoff_days'],
        //     [
        //         'value' => '7',
        //         'description' => 'Number of days before a trip when booking is allowed'
        //     ]
        // );
    }
}

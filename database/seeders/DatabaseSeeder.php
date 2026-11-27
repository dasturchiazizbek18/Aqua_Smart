<?php

namespace Database\Seeders;

use App\Models\AquaDevice;
use App\Models\PilotRequest;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@aquasmart.uz'],
            [
                'name' => 'Aqua Smart Admin',
                'password' => Hash::make('aqua2026'),
                'email_verified_at' => now(),
            ]
        );

        $devices = [
            [
                'code' => 'AQ-001',
                'name' => 'Asosiy rezervuar — 12-maktab',
                'location_type' => 'school',
                'water_level' => 78,
                'filter_efficiency' => 94,
                'pipe_status' => 'stable',
                'ultrasonic_status' => 'sinovda',
                'moisture_status' => 'faol',
                'filter_module_status' => 'tayyor',
                'wifi_status' => 'ulangan',
                'reclaimed_liters' => 18420,
                'last_filter_changed_at' => now()->subDays(12)->toDateString(),
                'is_primary' => true,
            ],
            [
                'code' => 'AQ-002',
                'name' => 'Xonadon namunasi — Bog\' sug\'orish',
                'location_type' => 'home',
                'water_level' => 64,
                'filter_efficiency' => 91,
                'pipe_status' => 'stable',
                'ultrasonic_status' => 'faol',
                'moisture_status' => 'faol',
                'filter_module_status' => 'tayyor',
                'wifi_status' => 'ulangan',
                'reclaimed_liters' => 9350,
                'last_filter_changed_at' => now()->subDays(21)->toDateString(),
                'is_primary' => false,
            ],
            [
                'code' => 'AQ-003',
                'name' => 'STEM laboratoriya stendi',
                'location_type' => 'lab',
                'water_level' => 88,
                'filter_efficiency' => 97,
                'pipe_status' => 'stable',
                'ultrasonic_status' => 'sinovda',
                'moisture_status' => 'faol',
                'filter_module_status' => 'tayyor',
                'wifi_status' => 'ulangan',
                'reclaimed_liters' => 4120,
                'last_filter_changed_at' => now()->subDays(4)->toDateString(),
                'is_primary' => false,
            ],
        ];

        foreach ($devices as $device) {
            AquaDevice::updateOrCreate(['code' => $device['code']], $device);
        }

        if (PilotRequest::count() === 0) {
            PilotRequest::insert([
                [
                    'name' => 'Dilshod Karimov',
                    'phone' => '+998 90 412 33 10',
                    'organization_type' => 'school',
                    'note' => '24-maktab hovlisini sug\'orish uchun pilot o\'rnatish bo\'yicha.',
                    'status' => 'new',
                    'created_at' => now()->subHours(3),
                    'updated_at' => now()->subHours(3),
                ],
                [
                    'name' => 'Malika Rustamova',
                    'phone' => '@malika_eco',
                    'organization_type' => 'investor',
                    'note' => 'Yoshlar startap tanlovi hamkorligi va korpus ishlab chiqarish masalasi.',
                    'status' => 'contacted',
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subHours(6),
                ],
                [
                    'name' => 'Sardorbek Alimov',
                    'phone' => '+998 99 780 15 44',
                    'organization_type' => 'home',
                    'note' => 'Hovlidagi gul va daraxtlar uchun tabiiy filtr tizimiga buyurtma.',
                    'status' => 'approved',
                    'created_at' => now()->subDays(2),
                    'updated_at' => now()->subDay(),
                ],
            ]);
        }
    }
}

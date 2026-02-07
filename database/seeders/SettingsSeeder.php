<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'group' => null,
                'key' => 'user_ios_min_version',
                'value' => '1.0.0',
            ],
            [
                'group' => null,
                'key' => 'user_android_min_version',
                'value' => '1.0.0',
            ],
            [
                'group' => null,
                'key' => 'contact_us_whatsapp_number',
                'value' => '965-1111111111',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}

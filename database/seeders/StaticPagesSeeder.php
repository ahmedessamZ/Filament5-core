<?php

namespace Database\Seeders;

use App\Enum\StatusEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaticPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title_en'   => 'About Us',
                'title_ar'   => 'حولنا',
                'body_en'    => 'This is the About Us page content.',
                'body_ar'    => 'هذه هي محتويات صفحة حولنا.',
                'slug'       => 'about-us',
                'activation' => StatusEnum::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title_en'   => 'Terms and Conditions',
                'title_ar'   => 'الشروط والأحكام',
                'body_en'    => 'This page outlines our terms and conditions.',
                'body_ar'    => 'توضح هذه الصفحة الشروط والأحكام لدينا.',
                'slug'       => 'terms',
                'activation' => StatusEnum::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title_en'   => 'Privacy Policy',
                'title_ar'   => 'سياسة الخصوصية',
                'body_en'    => 'This page details our privacy policy.',
                'body_ar'    => 'توضح هذه الصفحة سياسة الخصوصية لدينا.',
                'slug'       => 'privacy-policy',
                'activation' => StatusEnum::ACTIVE->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($pages as $page) {
            DB::table('static_pages')->updateOrInsert(
                ['slug' => $page['slug']],
                $page
            );
        }

    }
}

<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SectionSeeder extends Seeder
{
  public function run(): void
    {
        $sections = [
            [
                'title' => [
                    'ar' => 'طبيب بشرى',
                    'en' => 'General Physician',
                ],
            ],
            [
                'title' => [
                    'ar' => 'طبيب اسنان',
                    'en' => 'Dentist',
                ],
            ],
            [
                'title' => [
                    'ar' => 'طبيب علاج طبيعى',
                    'en' => 'Physiotherapist',
                ],
            ],
            [
                'title' => [
                    'ar' => 'طبيب تغذية',
                    'en' => 'Nutritionist',
                ],
            ],
        ];

        foreach ($sections as $section) {
            Section::create([
                'title' => $section['title'],
                'is_active' => true,
            ]);
        }
    }
}

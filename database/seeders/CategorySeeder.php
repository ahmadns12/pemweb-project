<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Seminar',
                'slug' => 'seminar',
                'description' => 'Seminar, talkshow, dan kuliah umum bersama praktisi industri maupun akademisi.',
            ],
            [
                'name' => 'Workshop',
                'slug' => 'workshop',
                'description' => 'Pelatihan praktik langsung (hands-on) untuk mengasah keterampilan teknis dan kreatif mahasiswa.',
            ],
            [
                'name' => 'Konser',
                'slug' => 'konser',
                'description' => 'Pertunjukan musik dan malam puncak seni dari komunitas kampus maupun bintang tamu.',
            ],
            [
                'name' => 'Lomba',
                'slug' => 'lomba',
                'description' => 'Kompetisi akademik dan non-akademik tingkat fakultas, universitas, hingga nasional.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ],
            );
        }
    }
}


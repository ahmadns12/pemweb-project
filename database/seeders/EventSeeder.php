<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@eventku.test')->firstOrFail();

        $categoryIds = Category::whereIn('slug', ['seminar', 'workshop', 'konser', 'lomba'])
            ->get()
            ->pluck('id', 'slug');

        $today = Carbon::today();

        // 10 event kampus: 8 published (masa depan), 1 draft (masa depan), 1 finished (masa lalu)
        $events = [
            // Seminar (3)
            [
                'category' => 'seminar',
                'title' => 'Seminar Nasional Kecerdasan Buatan 2027',
                'slug' => 'seminar-nasional-kecerdasan-buatan-2027',
                'description' => 'Seminar nasional yang mengupas tren, peluang karier, serta etika pemanfaatan AI generatif di dunia industri dan perguruan tinggi.',
                'location' => 'Auditorium Utama Gedung Rektorat',
                'start_at' => $today->copy()->addDays(21)->setTime(8, 0),
                'end_at' => $today->copy()->addDays(21)->setTime(15, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],
            [
                'category' => 'seminar',
                'title' => 'Seminar Karier: Personal Branding untuk Fresh Graduate',
                'slug' => 'seminar-karier-personal-branding-fresh-graduate',
                'description' => 'Strategi menyusun portofolio, CV ramah ATS, serta simulasi wawancara kerja bersama praktisi HR perusahaan teknologi.',
                'location' => 'Aula Fakultas Ekonomi dan Bisnis',
                'start_at' => $today->copy()->addDays(10)->setTime(9, 0),
                'end_at' => $today->copy()->addDays(10)->setTime(12, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],
            [
                'category' => 'seminar',
                'title' => 'Talkshow Kewirausahaan Mahasiswa',
                'slug' => 'talkshow-kewirausahaan-mahasiswa',
                'description' => 'Sesi berbagi pengalaman bersama alumni pendiri startup kampus mengenai validasi ide bisnis dan pendanaan awal.',
                'location' => 'Gedung Student Center Lt. 2',
                'start_at' => $today->copy()->subDays(14)->setTime(13, 0),
                'end_at' => $today->copy()->subDays(14)->setTime(16, 0),
                'status' => Event::STATUS_FINISHED,
            ],

            // Workshop (3)
            [
                'category' => 'workshop',
                'title' => 'Workshop Laravel & MongoDB untuk Pemula',
                'slug' => 'workshop-laravel-mongodb-untuk-pemula',
                'description' => 'Pelatihan intensif membangun aplikasi web dan REST API menggunakan Laravel dan MongoDB lengkap dengan autentikasi Sanctum.',
                'location' => 'Laboratorium Komputer 3, Fakultas Ilmu Komputer',
                'start_at' => $today->copy()->addDays(17)->setTime(8, 30),
                'end_at' => $today->copy()->addDays(17)->setTime(16, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],
            [
                'category' => 'workshop',
                'title' => 'Workshop UI/UX Design dengan Figma',
                'slug' => 'workshop-ui-ux-design-dengan-figma',
                'description' => 'Praktik merancang antarmuka aplikasi mobile mulai dari user research, wireframing, design system, hingga interactive prototyping.',
                'location' => 'Ruang Multimedia Gedung B',
                'start_at' => $today->copy()->addDays(24)->setTime(9, 0),
                'end_at' => $today->copy()->addDays(24)->setTime(15, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],
            [
                'category' => 'workshop',
                'title' => 'Workshop Fotografi Smartphone',
                'slug' => 'workshop-fotografi-smartphone',
                'description' => 'Teknik komposisi, pencahayaan alami, dan mobile editing untuk kebutuhan publikasi dokumentasi organisasi mahasiswa.',
                'location' => 'Taman Kampus & Ruang Seminar Perpustakaan',
                'start_at' => $today->copy()->addDays(45)->setTime(9, 0),
                'end_at' => $today->copy()->addDays(45)->setTime(14, 0),
                'status' => Event::STATUS_DRAFT,
            ],

            // Konser (2)
            [
                'category' => 'konser',
                'title' => 'Konser Amal Dies Natalis Kampus',
                'slug' => 'konser-amal-dies-natalis-kampus',
                'description' => 'Malam puncak Dies Natalis kampus yang menampilkan UKM Musik dan musisi tamu. Hasil penjualan tiket didonasikan untuk beasiswa.',
                'location' => 'Lapangan Utama Kampus',
                'start_at' => $today->copy()->addDays(30)->setTime(18, 30),
                'end_at' => $today->copy()->addDays(30)->setTime(23, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],
            [
                'category' => 'konser',
                'title' => 'Malam Akustik Mahasiswa',
                'slug' => 'malam-akustik-mahasiswa',
                'description' => 'Pertunjukan musik akustik santai lintas fakultas sebagai wadah apresiasi karya musik orisinal mahasiswa.',
                'location' => 'Amphitheater Fakultas Ilmu Budaya',
                'start_at' => $today->copy()->addDays(12)->setTime(19, 0),
                'end_at' => $today->copy()->addDays(12)->setTime(22, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],

            // Lomba (2)
            [
                'category' => 'lomba',
                'title' => 'Hackathon Inovasi Digital Kampus 2027',
                'slug' => 'hackathon-inovasi-digital-kampus-2027',
                'description' => 'Kompetisi pemrograman 24 jam bagi tim mahasiswa untuk menciptakan solusi digital berkelanjutan di lingkungan kampus.',
                'location' => 'Gedung Inovasi & Inkubator Bisnis',
                'start_at' => $today->copy()->addDays(35)->setTime(8, 0),
                'end_at' => $today->copy()->addDays(36)->setTime(8, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],
            [
                'category' => 'lomba',
                'title' => 'Lomba Debat Bahasa Inggris Antar Fakultas',
                'slug' => 'lomba-debat-bahasa-inggris-antar-fakultas',
                'description' => 'Kompetisi debat format British Parliamentary antar fakultas untuk menjaring delegasi terbaik menuju NUDC.',
                'location' => 'Gedung Pusat Bahasa',
                'start_at' => $today->copy()->addDays(28)->setTime(8, 0),
                'end_at' => $today->copy()->addDays(29)->setTime(17, 0),
                'status' => Event::STATUS_PUBLISHED,
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                ['slug' => $event['slug']],
                [
                    'category_id' => $categoryIds[$event['category']],
                    'created_by' => $admin->id,
                    'title' => $event['title'],
                    'description' => $event['description'],
                    'location' => $event['location'],
                    'start_at' => $event['start_at'],
                    'end_at' => $event['end_at'],
                    'status' => $event['status'],
                ],
            );
        }
    }
}


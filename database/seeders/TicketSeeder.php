<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $ticketsByEvent = [
            'seminar-nasional-kecerdasan-buatan-2027' => [
                ['name' => 'Early Bird', 'price' => 35000, 'quota' => 100, 'early' => true],
                ['name' => 'Reguler', 'price' => 50000, 'quota' => 200],
                ['name' => 'VIP', 'price' => 150000, 'quota' => 30],
            ],
            'seminar-karier-personal-branding-fresh-graduate' => [
                ['name' => 'Gratis Mahasiswa', 'price' => 0, 'quota' => 150],
                ['name' => 'Umum', 'price' => 25000, 'quota' => 50],
            ],
            'talkshow-kewirausahaan-mahasiswa' => [
                ['name' => 'Gratis', 'price' => 0, 'quota' => 120],
                ['name' => 'Paket Networking', 'price' => 30000, 'quota' => 40],
            ],
            'workshop-laravel-mongodb-untuk-pemula' => [
                ['name' => 'Early Bird', 'price' => 75000, 'quota' => 20, 'early' => true],
                ['name' => 'Reguler', 'price' => 100000, 'quota' => 40],
                ['name' => 'VIP + Mentoring', 'price' => 175000, 'quota' => 15],
            ],
            'workshop-ui-ux-design-dengan-figma' => [
                ['name' => 'Early Bird', 'price' => 60000, 'quota' => 25, 'early' => true],
                ['name' => 'Reguler', 'price' => 85000, 'quota' => 35],
            ],
            'workshop-fotografi-smartphone' => [
                ['name' => 'Reguler', 'price' => 40000, 'quota' => 30],
                ['name' => 'Paket + Sertifikat Cetak', 'price' => 65000, 'quota' => 20],
            ],
            'konser-amal-dies-natalis-kampus' => [
                ['name' => 'Early Bird', 'price' => 50000, 'quota' => 300, 'early' => true],
                ['name' => 'Reguler', 'price' => 75000, 'quota' => 700],
                ['name' => 'VIP', 'price' => 200000, 'quota' => 100],
            ],
            'malam-akustik-mahasiswa' => [
                ['name' => 'Gratis', 'price' => 0, 'quota' => 250],
                ['name' => 'Donasi Pendukung', 'price' => 20000, 'quota' => 50],
            ],
            'hackathon-inovasi-digital-kampus-2027' => [
                ['name' => 'Early Bird (per Tim)', 'price' => 100000, 'quota' => 15, 'early' => true],
                ['name' => 'Reguler (per Tim)', 'price' => 150000, 'quota' => 25],
            ],
            'lomba-debat-bahasa-inggris-antar-fakultas' => [
                ['name' => 'Pendaftaran Tim', 'price' => 50000, 'quota' => 16],
                ['name' => 'Penonton Gratis', 'price' => 0, 'quota' => 100],
            ],
        ];

        $events = Event::whereIn('slug', array_keys($ticketsByEvent))
            ->get()
            ->keyBy('slug');

        foreach ($ticketsByEvent as $slug => $tickets) {
            $event = $events->get($slug);

            if (! $event) {
                $this->command?->warn("Event '{$slug}' tidak ditemukan, tiket dilewati.");

                continue;
            }

            $saleStart = $event->start_at->copy()->subDays(30)->startOfDay();

            foreach ($tickets as $ticket) {
                $saleEnd = ($ticket['early'] ?? false)
                    ? $event->start_at->copy()->subDays(14)->endOfDay()
                    : $event->start_at->copy()->subDay()->endOfDay();

                Ticket::updateOrCreate(
                    [
                        'event_id' => $event->id,
                        'name' => $ticket['name'],
                    ],
                    [
                        'price' => $ticket['price'],
                        'quota' => $ticket['quota'],
                        'sale_start' => $saleStart,
                        'sale_end' => $saleEnd,
                    ],
                );
            }
        }
    }
}


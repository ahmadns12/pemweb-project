<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class ParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $registrations = [
            // 1. confirmed (otomatis mendapat ticket_code unik EVT-XXXXXX)
            [
                'email' => 'user@eventku.test',
                'event' => 'seminar-nasional-kecerdasan-buatan-2027',
                'ticket' => 'Reguler',
                'quantity' => 1,
                'status' => Participant::STATUS_CONFIRMED,
                'payment_proof' => 'payment-proofs/user-seminar-ai.jpg',
            ],
            [
                'email' => 'budi@eventku.test',
                'event' => 'seminar-nasional-kecerdasan-buatan-2027',
                'ticket' => 'Early Bird',
                'quantity' => 2,
                'status' => Participant::STATUS_CONFIRMED,
                'payment_proof' => 'payment-proofs/budi-seminar-ai.jpg',
            ],
            [
                'email' => 'siti@eventku.test',
                'event' => 'seminar-karier-personal-branding-fresh-graduate',
                'ticket' => 'Gratis Mahasiswa',
                'quantity' => 1,
                'status' => Participant::STATUS_CONFIRMED,
            ],
            [
                'email' => 'andi@eventku.test',
                'event' => 'talkshow-kewirausahaan-mahasiswa',
                'ticket' => 'Gratis',
                'quantity' => 1,
                'status' => Participant::STATUS_CONFIRMED,
                'checked_in' => true,
            ],
            [
                'email' => 'andi@eventku.test',
                'event' => 'malam-akustik-mahasiswa',
                'ticket' => 'Gratis',
                'quantity' => 1,
                'status' => Participant::STATUS_CONFIRMED,
            ],

            // 2. pending (belum mengunggah bukti pembayaran, tanpa ticket_code)
            [
                'email' => 'user@eventku.test',
                'event' => 'konser-amal-dies-natalis-kampus',
                'ticket' => 'VIP',
                'quantity' => 2,
                'status' => Participant::STATUS_PENDING,
            ],
            [
                'email' => 'siti@eventku.test',
                'event' => 'lomba-debat-bahasa-inggris-antar-fakultas',
                'ticket' => 'Pendaftaran Tim',
                'quantity' => 1,
                'status' => Participant::STATUS_PENDING,
                'notes' => 'Delegasi Fakultas Hukum.',
            ],

            // 3. waiting_verification (bukti bayar diunggah, menunggu verifikasi admin, tanpa ticket_code)
            [
                'email' => 'user@eventku.test',
                'event' => 'workshop-laravel-mongodb-untuk-pemula',
                'ticket' => 'Early Bird',
                'quantity' => 1,
                'status' => Participant::STATUS_WAITING_VERIFICATION,
                'payment_proof' => 'payment-proofs/user-workshop-laravel.jpg',
            ],
            [
                'email' => 'andi@eventku.test',
                'event' => 'konser-amal-dies-natalis-kampus',
                'ticket' => 'Reguler',
                'quantity' => 3,
                'status' => Participant::STATUS_WAITING_VERIFICATION,
                'payment_proof' => 'payment-proofs/andi-konser-amal.jpg',
            ],

            // 4. rejected (ditolak admin, kuota tidak terhitung sold, tanpa ticket_code)
            [
                'email' => 'budi@eventku.test',
                'event' => 'hackathon-inovasi-digital-kampus-2027',
                'ticket' => 'Early Bird (per Tim)',
                'quantity' => 1,
                'status' => Participant::STATUS_REJECTED,
                'payment_proof' => 'payment-proofs/budi-hackathon.jpg',
                'notes' => 'Nominal pada bukti transfer tidak sesuai tagihan.',
            ],

            // 5. cancelled (dibatalkan peserta, kuota tidak terhitung sold, tanpa ticket_code)
            [
                'email' => 'siti@eventku.test',
                'event' => 'workshop-ui-ux-design-dengan-figma',
                'ticket' => 'Reguler',
                'quantity' => 1,
                'status' => Participant::STATUS_CANCELLED,
                'notes' => 'Dibatalkan peserta karena jadwal kuliah pengganti.',
            ],
        ];

        $users = User::whereIn('email', array_unique(array_column($registrations, 'email')))
            ->get()
            ->keyBy('email');

        $events = Event::whereIn('slug', array_unique(array_column($registrations, 'event')))
            ->get()
            ->keyBy('slug');

        foreach ($registrations as $row) {
            $user = $users->get($row['email'])
                ?? throw new RuntimeException("User '{$row['email']}' tidak ditemukan.");
            $event = $events->get($row['event'])
                ?? throw new RuntimeException("Event '{$row['event']}' tidak ditemukan.");

            $ticket = Ticket::where('event_id', $event->id)
                ->where('name', $row['ticket'])
                ->firstOrFail();

            $values = [
                'event_id' => $event->id,
                'quantity' => $row['quantity'],
                'total_price' => (int) $ticket->price * $row['quantity'],
                'payment_proof' => $ticket->isFree() ? null : ($row['payment_proof'] ?? null),
                'status' => $row['status'],
                'checked_in_at' => ($row['checked_in'] ?? false)
                    ? $event->start_at->copy()->addMinutes(20)
                    : null,
                'notes' => $row['notes'] ?? null,
            ];

            // Status selain confirmed diset null agar hook `saving` melakukan offsetUnset('ticket_code')
            // sehingga field ticket_code benar-benar tidak ada di dokumen MongoDB.
            if ($row['status'] !== Participant::STATUS_CONFIRMED) {
                $values['ticket_code'] = null;
            }

            Participant::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'ticket_id' => $ticket->id,
                ],
                $values,
            );
        }

        $this->syncTicketSold();
    }

    /**
     * Sinkronkan ulang field `sold` di setiap Ticket berdasarkan total quantity
     * peserta aktif (status selain cancelled & rejected).
     */
    private function syncTicketSold(): void
    {
        Ticket::all()->each(function (Ticket $ticket): void {
            $activeSold = (int) Participant::where('ticket_id', $ticket->id)
                ->whereNotIn('status', Participant::INACTIVE_STATUSES)
                ->sum('quantity');

            $ticket->sold = $activeSold;
            $ticket->save();
        });
    }
}


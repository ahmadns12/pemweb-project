<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

class Participant extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_WAITING_VERIFICATION = 'waiting_verification';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_WAITING_VERIFICATION,
        self::STATUS_CONFIRMED,
        self::STATUS_REJECTED,
        self::STATUS_CANCELLED,
    ];

    public const INACTIVE_STATUSES = [
        self::STATUS_REJECTED,
        self::STATUS_CANCELLED,
    ];

    public const TICKET_CODE_PREFIX = 'EVT-';

    protected $connection = 'mongodb';
    protected $table = 'participants';

    protected $fillable = [
        'user_id',
        'ticket_id',
        'event_id',
        'ticket_code',
        'quantity',
        'total_price',
        'payment_proof',
        'status',
        'checked_in_at',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'total_price' => 'integer',
        'checked_in_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => self::STATUS_PENDING,
    ];

    protected static function booted(): void
    {
        static::saving(function (Participant $participant): void {
            $attributes = $participant->getAttributes();
            $code = $attributes['ticket_code'] ?? null;

            if ($participant->status === self::STATUS_CONFIRMED && blank($code)) {
                $participant->ticket_code = static::generateTicketCode();

                return;
            }

            // Jangan pernah menyimpan ticket_code bernilai null/kosong agar tidak bentrok
            // pada sparse unique index MongoDB (hanya dokumen tanpa field yang dilewati index).
            if (blank($code) && (array_key_exists('ticket_code', $attributes) || array_key_exists('ticket_code', $participant->getRawOriginal()))) {
                $participant->offsetUnset('ticket_code');
            }
        });
    }

    /**
     * Membuat kode tiket unik berformat EVT-XXXXXX (6 karakter huruf kapital & angka).
     */
    public static function generateTicketCode(): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIndex = strlen($characters) - 1;

        do {
            $suffix = '';
            for ($i = 0; $i < 6; $i++) {
                $suffix .= $characters[random_int(0, $maxIndex)];
            }
            $code = self::TICKET_CODE_PREFIX . $suffix;
        } while (static::where('ticket_code', $code)->exists());

        return $code;
    }

    public function isActive(): bool
    {
        return ! in_array($this->status, self::INACTIVE_STATUSES, true);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}


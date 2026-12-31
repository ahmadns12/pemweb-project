<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use MongoDB\Laravel\Eloquent\Model;

class Ticket extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'tickets';

    protected $fillable = [
        'event_id',
        'name',
        'price',
        'quota',
        'sold',
        'sale_start',
        'sale_end',
    ];

    protected $casts = [
        'price' => 'integer',
        'quota' => 'integer',
        'sold' => 'integer',
        'sale_start' => 'datetime',
        'sale_end' => 'datetime',
    ];

    protected $attributes = [
        'sold' => 0,
    ];

    protected $appends = [
        'remaining_quota',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class, 'ticket_id');
    }

    public function isFree(): bool
    {
        return (int) $this->price === 0;
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, (int) $this->quota - (int) $this->sold);
    }
}


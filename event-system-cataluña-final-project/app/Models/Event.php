<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'venue_id',
        'title',
        'description',
        'poster',
        'tag_color',
        'start_date',
        'end_date',
        'status',
        'ticket_price',
        'max_attendees',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'ticket_price' => 'decimal:2',
        ];
    }

    // RELATIONSHIP: Each event belongs to one venue
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    // RELATIONSHIP: One event has many attendees
    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendee extends Model
{
    protected $fillable = [
        'event_id',
        'full_name',
        'email',
        'phone',
        'ticket_type',
        'checked_in',
    ];

    protected function casts(): array
    {
        return [
            'checked_in' => 'boolean',
        ];
    }

    // RELATIONSHIP: Each attendee belongs to one event
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $fillable = [
        'name',
        'city',
        'address',
        'capacity',
        'contact_number',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }

    // RELATIONSHIP: One venue has many events
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model registrace návštěvníka na akci (tabulka `registrations`).
 * Sloupce: event_id, name, email, registered_at.
 */
class Registration extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'name', 'email', 'registered_at'];

    protected function casts(): array
    {
        return ['registered_at' => 'datetime'];
    }

    /** Relace N:1 – registrace patří jedné akci. */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}

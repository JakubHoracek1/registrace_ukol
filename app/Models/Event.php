<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Model akce (tabulka `events`).
 * Sloupce: title, location, starts_at, capacity, published.
 */
class Event extends Model
{
    use HasFactory;

    /** Pole povolená pro hromadné vyplnění (Event::create / ->update) – ochrana proti mass assignment. */
    protected $fillable = ['title', 'location', 'starts_at', 'capacity', 'published'];

    /** Přetypování sloupců: starts_at se chová jako Carbon (datum), published jako bool. */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'published' => 'boolean',
        ];
    }

    /** Relace 1:N – jedna akce má mnoho registrací. */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Scope pro veřejný seznam: pouze publikované akce, které teprve začnou.
     * Použití: Event::publicUpcoming()->get()
     */
    public function scopePublicUpcoming(Builder $query): Builder
    {
        return $query->where('published', true)->where('starts_at', '>', now());
    }

    /**
     * Scope filtru: podle měsíce (formát YYYY-MM z <input type="month">) a části názvu místa.
     * Nevalidní měsíc nebo prázdné místo se ignoruje.
     */
    public function scopeFilter(Builder $query, ?string $month, ?string $location): Builder
    {
        if ($month && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            // První a poslední okamžik vybraného měsíce
            $start = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfMonth();
            $query->whereBetween('starts_at', [$start, $start->copy()->endOfMonth()]);
        }

        if ($location !== null && trim($location) !== '') {
            $query->where('location', 'like', '%'.trim($location).'%');
        }

        return $query;
    }

    /** Zbývající kapacita = kapacita − počet registrací (nikdy záporná). */
    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->registrations()->count());
    }

    /** Je akce plně obsazena? */
    public function isFull(): bool
    {
        return $this->remainingCapacity() === 0;
    }

    /** Teprve se uskuteční (začátek je v budoucnu)? */
    public function isUpcoming(): bool
    {
        return $this->starts_at->isFuture();
    }
}

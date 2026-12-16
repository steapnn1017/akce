<?php

// model Event = jedna akce (radek v tabulce events)

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // umozni Event::factory() (testy, seeder)
use Illuminate\Database\Eloquent\Model;                // zakladni trida modelu

class Event extends Model
{
    use HasFactory; // factory je v database/factories/EventFactory.php

    // sloupce, ktere jde hromadne vyplnit z formulare (ochrana proti podstrcenym polim)
    protected $fillable = ['title', 'location', 'starts_at', 'capacity', 'published'];

    // prevod typu: starts_at bude datum (Carbon), published true/false
    protected $casts = ['starts_at' => 'datetime', 'published' => 'boolean'];

    // vazba: akce ma vic registraci ($event->registrations)
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // "scope" = predpripraveny filtr, pouziti: Event::public()->get()
    // verejne jsou jen publikovane akce, ktere teprve budou
    public function scopePublic($query)
    {
        return $query->where('published', true)->where('starts_at', '>', now());
    }

    // je akce verejna? (stejna podminka jako scope, jen pro jednu akci)
    public function isPublic(): bool
    {
        return $this->published && $this->starts_at->isFuture();
    }

    // kolik mist jeste zbyva (kapacita minus pocet registraci, nikdy min nez 0)
    public function freeSpots(): int
    {
        return max(0, $this->capacity - $this->registrations()->count());
    }

    // je akce plna?
    public function isFull(): bool
    {
        return $this->freeSpots() === 0;
    }
}

<?php

// model Registration = jedna registrace navstevnika na akci

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // zakladni trida modelu

class Registration extends Model
{
    // tabulka nema created_at/updated_at, cas registrace je v registered_at
    public $timestamps = false;

    // sloupce, ktere jde vyplnit najednou
    protected $fillable = ['event_id', 'name', 'email', 'registered_at'];

    // registered_at bude datum (da se formatovat ->format('j. n. Y'))
    protected $casts = ['registered_at' => 'datetime'];

    // vazba zpet: registrace patri k jedne akci ($registration->event)
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}

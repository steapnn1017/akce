<?php

// routes/web.php = seznam adres (url) a co se na nich stane

use App\Http\Controllers\EventController; // jediny controller aplikace
use Illuminate\Support\Facades\Route;     // trida na definovani rout

// verejny seznam budoucich publikovanych akci (s filtrem mesic + misto)
Route::get('/', [EventController::class, 'home'])->name('home');

// resource = 7 rout najednou pro CRUD akci:
// GET /events (index), GET /events/create, POST /events (store),
// GET /events/{event} (show), GET /events/{event}/edit, PUT /events/{event} (update), DELETE /events/{event} (destroy)
Route::resource('events', EventController::class);

// registrace navstevnika z detailu akce
Route::post('/events/{event}/register', [EventController::class, 'register'])->name('events.register');

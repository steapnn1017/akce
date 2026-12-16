<?php

// migrace = popis tabulek v databazi
// spusti se prikazem: php artisan migrate (nebo composer setup)

use Illuminate\Database\Migrations\Migration; // zakladni trida migrace
use Illuminate\Database\Schema\Blueprint;     // $table = "nakres" tabulky
use Illuminate\Support\Facades\Schema;        // vytvari a maze tabulky

return new class extends Migration
{
    // up() = co se stane pri migrate (vytvoreni tabulek)
    public function up(): void
    {
        // tabulka akci
        Schema::create('events', function (Blueprint $table) {
            $table->id();                                  // id akce (1, 2, 3...)
            $table->string('title');                       // nazev akce
            $table->string('location');                    // misto konani
            $table->dateTime('starts_at');                 // datum a cas zacatku
            $table->unsignedInteger('capacity');           // kolik lidi se muze registrovat
            $table->boolean('published')->default(false);  // true = vidi ji verejnost
            $table->timestamps();                          // created_at a updated_at
        });

        // tabulka registraci (kdo se prihlasil na jakou akci)
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();                                                    // id registrace
            $table->foreignId('event_id')->constrained()->cascadeOnDelete(); // na jakou akci, pri smazani akce se smazou i registrace
            $table->string('name');                                          // jmeno navstevnika
            $table->string('email');                                         // jeho e-mail
            $table->dateTime('registered_at');                               // kdy se registroval
            $table->unique(['event_id', 'email']);                           // pojistka v db: stejny e-mail jen jednou na akci
        });
    }

    // down() = vraceni zpet (php artisan migrate:rollback), smaze tabulky
    public function down(): void
    {
        Schema::dropIfExists('registrations'); // nejdriv registrace (odkazuji na akce)
        Schema::dropIfExists('events');        // pak akce
    }
};

<?php

// seeder = naplni databazi ukazkovymi daty
// spusti se: php artisan db:seed (nebo composer setup)

namespace Database\Seeders;

use App\Models\Event;           // model akce
use Illuminate\Database\Seeder; // zakladni trida seederu

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // par konkretnich akci, at je co ukazat
        $jazz = Event::create(['title' => 'Jazz v parku', 'location' => 'Zlín', 'starts_at' => now()->addDays(10)->setTime(19, 0), 'capacity' => 3, 'published' => true]);
        Event::create(['title' => 'Workshop keramiky', 'location' => 'Brno', 'starts_at' => now()->addMonth()->setTime(16, 0), 'capacity' => 12, 'published' => true]);
        Event::create(['title' => 'Tajná generálka', 'location' => 'Zlín', 'starts_at' => now()->addDays(5)->setTime(18, 0), 'capacity' => 20, 'published' => false]); // neverejna
        Event::create(['title' => 'Loňský festival', 'location' => 'Praha', 'starts_at' => now()->subMonth(), 'capacity' => 100, 'published' => true]);       // uz probehla

        // jazz zaplnime, at je videt "obsazeno"
        foreach (['Jana Nováková', 'Petr Svoboda', 'Eva Dvořáková'] as $i => $name) {
            $jazz->registrations()->create(['name' => $name, 'email' => "host$i@example.cz", 'registered_at' => now()]);
        }

        // a 6 nahodnych akci z factory
        Event::factory(6)->create();
    }
}

<?php

// factory = "vyrobna" nahodnych akci pro testy a seeder
// pouziti: Event::factory()->create() nebo Event::factory(5)->create(['published' => false])

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory; // zakladni trida factory

class EventFactory extends Factory
{
    // definition() vrati hodnoty jedne nahodne akce
    public function definition(): array
    {
        return [
            // nahodny nazev a misto z kratkych seznamu (bez knihovny faker, at je to jednoduchy)
            'title' => collect(['Koncert', 'Přednáška', 'Workshop', 'Festival', 'Promítání'])->random().' '.rand(1, 99),
            'location' => collect(['Zlín', 'Brno', 'Praha', 'Olomouc'])->random(),
            'starts_at' => now()->addDays(rand(1, 90))->setTime(rand(9, 20), 0), // nekdy v pristich 3 mesicich
            'capacity' => rand(5, 50),  // 5 az 50 mist
            'published' => true,        // defaultne verejna (v testu se da prepsat)
        ];
    }
}

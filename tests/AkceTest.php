<?php

// automaticke testy, spusteni: php artisan test
// kazda metoda test_... posle pozadavek jako prohlizec a pak overi vysledek
// db je v pameti (phpunit.xml), RefreshDatabase ji pred kazdym testem vycisti

namespace Tests;

use App\Models\Event;                              // model akce
use Illuminate\Foundation\Testing\RefreshDatabase; // cista db pro kazdy test
use Illuminate\Foundation\Testing\TestCase;        // zakladni trida testu laravelu

class AkceTest extends TestCase
{
    use RefreshDatabase;

    // vytvoreni akce pres formular
    public function test_vytvori_akci(): void
    {
        $this->post('/events', ['title' => 'Koncert', 'location' => 'Zlín', 'starts_at' => '2030-01-01T18:00', 'capacity' => 10, 'published' => 1])
            ->assertRedirect();

        $this->assertDatabaseHas('events', ['title' => 'Koncert', 'published' => true]);
    }

    // validace akce: prazdny nazev a misto, kapacita 0
    public function test_validace_akce(): void
    {
        $this->post('/events', ['title' => '', 'location' => '', 'starts_at' => '2030-01-01T18:00', 'capacity' => 0])
            ->assertSessionHasErrors(['title', 'location', 'capacity']);

        $this->assertSame(0, Event::count()); // nic se neulozilo
    }

    // neverejna akce neni v seznamu a neda se na ni registrovat
    public function test_neverejna_akce(): void
    {
        $hidden = Event::factory()->create(['title' => 'Tajná akce', 'published' => false]);
        $past = Event::factory()->create(['title' => 'Stará akce', 'starts_at' => now()->subDay()]);
        Event::factory()->create(['title' => 'Veřejná akce']);

        // v seznamu je jen verejna budouci akce
        $this->get('/')->assertSee('Veřejná akce')->assertDontSee('Tajná akce')->assertDontSee('Stará akce');

        // registrace na skrytou i probehlou akci -> 404
        $this->post("/events/$hidden->id/register", ['name' => 'Jan', 'email' => 'jan@example.cz'])->assertNotFound();
        $this->post("/events/$past->id/register", ['name' => 'Jan', 'email' => 'jan@example.cz'])->assertNotFound();
        $this->assertDatabaseCount('registrations', 0);
    }

    // stejny e-mail se nesmi registrovat dvakrat (ani s velkymi pismeny)
    public function test_duplicita_emailu(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);

        $this->post("/events/$event->id/register", ['name' => 'Jan', 'email' => 'jan@example.cz'])->assertSessionHasNoErrors();
        $this->post("/events/$event->id/register", ['name' => 'Jan', 'email' => 'JAN@example.cz'])->assertSessionHasErrors('email');

        $this->assertSame(1, $event->registrations()->count());
    }

    // neplatny e-mail neprojde
    public function test_neplatny_email(): void
    {
        $event = Event::factory()->create();

        $this->post("/events/$event->id/register", ['name' => 'Jan', 'email' => 'neni-email'])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('registrations', 0);
    }

    // plna kapacita: dalsi registrace se odmitne
    public function test_plna_kapacita(): void
    {
        $event = Event::factory()->create(['capacity' => 1]);

        $this->post("/events/$event->id/register", ['name' => 'Jan', 'email' => 'jan@example.cz'])->assertSessionHasNoErrors();
        $this->post("/events/$event->id/register", ['name' => 'Eva', 'email' => 'eva@example.cz'])->assertSessionHasErrors('email');

        $this->assertSame(1, $event->registrations()->count());
        $this->get("/events/$event->id")->assertSee('registrace je uzavřená'); // detail ukaze uzavreni
    }

    // filtr podle mesice a mista
    public function test_filtr_mesic_a_misto(): void
    {
        Event::factory()->create(['title' => 'Zlín leden', 'location' => 'Zlín', 'starts_at' => '2030-01-10 18:00']);
        Event::factory()->create(['title' => 'Brno leden', 'location' => 'Brno', 'starts_at' => '2030-01-12 18:00']);
        Event::factory()->create(['title' => 'Zlín únor', 'location' => 'Zlín', 'starts_at' => '2030-02-10 18:00']);

        // http_build_query zakoduje diakritiku v url (Zlín -> Zl%C3%ADn) jako prohlizec
        $this->get('/?'.http_build_query(['month' => '2030-01', 'location' => 'Zlín']))
            ->assertSee('Zlín leden')->assertDontSee('Brno leden')->assertDontSee('Zlín únor');
    }
}

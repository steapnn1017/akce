<?php

// EventController = vsechna logika aplikace na jednom miste:
// verejny seznam, CRUD akci a registrace navstevniku

namespace App\Http\Controllers;

use App\Models\Event;           // model akce
use Illuminate\Http\Request;    // data z formulare / url
use Illuminate\Validation\Rule; // pokrocila validacni pravidla (unique s podminkou)

class EventController
{
    // ceske chybove hlasky validace (:attribute se nahradi nazvem pole z NAMES)
    const MESSAGES = [
        'required' => 'Pole :attribute je povinné.',
        'max' => 'Pole :attribute je moc dlouhé.',
        'date' => 'Zadejte platné datum a čas.',
        'integer' => 'Kapacita musí být celé číslo.',
        'capacity.min' => 'Kapacita musí být aspoň :min.',
        'email.email' => 'Zadejte platný e-mail.',
        'email.unique' => 'Tento e-mail už je na akci registrovaný.',
        'month.date_format' => 'Měsíc musí být ve tvaru RRRR-MM.',
    ];

    // ceske nazvy poli do hlasek
    const NAMES = ['title' => 'název', 'location' => 'místo', 'starts_at' => 'začátek', 'capacity' => 'kapacita', 'name' => 'jméno', 'email' => 'e-mail'];

    // GET / = verejny seznam (jen publikovane budouci akce)
    public function home(Request $request)
    {
        // mesic z filtru musi byt ve tvaru 2026-12 (nebo prazdny)
        $request->validate(['month' => 'nullable|date_format:Y-m'], self::MESSAGES);

        // zaklad dotazu: jen verejne akce, serazene od nejblizsi
        $query = Event::public()->orderBy('starts_at');

        // filtr podle mesice: "2026-12" rozdelime na rok a mesic
        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('starts_at', $year)->whereMonth('starts_at', $month);
        }

        // filtr podle mista
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        return view('home', [
            'events' => $query->get(),                                                          // vyfiltrovane akce
            'locations' => Event::public()->distinct()->orderBy('location')->pluck('location'), // mista do selectu
        ]);
    }

    // GET /events = sprava: vsechny akce vcetne neverejnych a probehlych
    public function index()
    {
        return view('events', ['events' => Event::withCount('registrations')->orderBy('starts_at')->get()]);
    }

    // GET /events/create = prazdny formular
    public function create()
    {
        return view('event-form', ['event' => new Event]);
    }

    // POST /events = ulozeni nove akce
    public function store(Request $request)
    {
        $event = Event::create($this->validated($request));
        return redirect()->route('events.show', $event)->with('ok', 'Akce byla vytvořena.');
    }

    // GET /events/{event} = detail akce + registracni formular
    public function show(Event $event)
    {
        return view('event', ['event' => $event]);
    }

    // GET /events/{event}/edit = formular s vyplnenymi udaji
    public function edit(Event $event)
    {
        return view('event-form', ['event' => $event]);
    }

    // PUT /events/{event} = ulozeni zmen
    public function update(Request $request, Event $event)
    {
        $event->update($this->validated($request, $event));
        return redirect()->route('events.show', $event)->with('ok', 'Změny jsou uložené.');
    }

    // DELETE /events/{event} = smazani akce (registrace se smazou s ni, viz migrace)
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('ok', 'Akce byla smazána.');
    }

    // POST /events/{event}/register = registrace navstevnika
    public function register(Request $request, Event $event)
    {
        // na neverejnou nebo uz probehlou akci se registrovat nejde -> 404 (jako by neexistovala)
        abort_unless($event->isPublic(), 404);

        // plna kapacita = registrace uzavrena
        if ($event->isFull()) {
            return back()->withErrors(['email' => 'Akce je plná, registrace je uzavřená.']);
        }

        // e-mail prevedeme na mala pismena, at Jan@x.cz a jan@x.cz je stejny e-mail
        $request->merge(['email' => strtolower(trim((string) $request->email))]);

        // validace: jmeno povinne, e-mail platny a na teto akci jeste nepouzity
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('registrations')->where('event_id', $event->id)],
        ], self::MESSAGES, self::NAMES);

        // ulozime registraci, cas registrace = ted
        $event->registrations()->create($data + ['registered_at' => now()]);

        return back()->with('ok', 'Registrace proběhla, těšíme se na vás!');
    }

    // spolecna validace akce pro store i update
    private function validated(Request $request, ?Event $event = null): array
    {
        // kapacitu nejde snizit pod pocet uz registrovanych (ale vzdy aspon 1)
        $min = max(1, $event ? $event->registrations()->count() : 0);

        $data = $request->validate([
            'title' => 'required|max:255',
            'location' => 'required|max:255',
            'starts_at' => 'required|date',
            'capacity' => "required|integer|min:$min",
        ], self::MESSAGES, self::NAMES);

        // checkbox: kdyz neni zaskrtnuty, prohlizec ho vubec neposle -> false
        $data['published'] = $request->boolean('published');

        return $data;
    }
}

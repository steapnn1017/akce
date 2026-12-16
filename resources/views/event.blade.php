{{-- detail akce: info, registracni formular a seznam registrovanych --}}
@extends('layout')
@section('title', $event->title)

@section('content')
    <p class="muted">{{ $event->starts_at->format('j. n. Y · H:i') }} · {{ $event->location }}</p>
    <h1>{{ $event->title }}</h1>

    <div class="box">
        {{-- 3 stavy: neverejna / plna / volna mista s formularem --}}
        @if (! $event->isPublic())
            <p class="muted">Akce není veřejná nebo už proběhla, registrace nejsou možné.</p>
        @elseif ($event->isFull())
            <p class="error">Kapacita je naplněná, registrace je uzavřená.</p>
        @else
            <p>Zbývá <strong>{{ $event->freeSpots() }}</strong> z {{ $event->capacity }} míst.</p>

            {{-- @csrf = skryty token, bez nej Laravel formular odmitne (ochrana proti podvrzeni) --}}
            <form method="post" action="{{ route('events.register', $event) }}">
                @csrf
                <label><span>Jméno</span>
                    {{-- old() vrati, co uzivatel napsal, kdyz validace neprojde --}}
                    <input name="name" value="{{ old('name') }}">
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </label>
                <label><span>E-mail</span>
                    <input type="email" name="email" value="{{ old('email') }}">
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </label>
                <button class="btn">Registrovat se</button>
            </form>
        @endif
    </div>

    {{-- sprava: seznam registraci a tlacitka --}}
    <div class="box">
        <h2>Registrovaní ({{ $event->registrations->count() }})</h2>
        @forelse ($event->registrations as $r)
            <p>{{ $r->name }} <span class="muted">· {{ $r->email }} · {{ $r->registered_at->format('j. n. Y H:i') }}</span></p>
        @empty
            <p class="muted">Zatím nikdo.</p>
        @endforelse

        <div class="actions">
            <a class="btn ghost" href="{{ route('events.edit', $event) }}">Upravit akci</a>
            {{-- mazani musi jit pres formular s metodou DELETE, odkaz umi jen GET --}}
            <form method="post" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Opravdu smazat akci i s registracemi?')">
                @csrf @method('DELETE')
                <button class="btn danger">Smazat</button>
            </form>
        </div>
    </div>
@endsection

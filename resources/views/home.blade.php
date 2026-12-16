{{-- verejny program: jen publikovane budouci akce + filtr mesic a misto --}}
@extends('layout')
@section('title', 'Program')

@section('content')
    <h1>Nadcházející akce</h1>

    {{-- filtr = obycejny GET formular, hodnoty se objevi v url (?month=2026-12&location=Zlín) --}}
    <form class="filters" method="get" action="{{ route('home') }}">
        <label><span>Měsíc</span>
            <input type="month" name="month" value="{{ request('month') }}">
        </label>
        <label><span>Místo</span>
            <select name="location">
                <option value="">Všechna místa</option>
                @foreach ($locations as $location)
                    {{-- @selected oznaci moznost, ktera je zrovna vybrana --}}
                    <option @selected(request('location') === $location)>{{ $location }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn">Filtrovat</button>
    </form>
    @error('month') <p class="error">{{ $message }}</p> @enderror

    {{-- @forelse = foreach, ktery ma i vetev pro prazdny seznam --}}
    <div class="grid">
        @forelse ($events as $event)
            <x-event-card :event="$event" />
        @empty
            <p class="muted">Žádné akce neodpovídají filtru.</p>
        @endforelse
    </div>
@endsection

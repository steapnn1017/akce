{{-- formular akce: stejny pro novou akci i upravu
     $event->exists = true, kdyz akce uz je v db (uprava) --}}
@extends('layout')
@section('title', $event->exists ? 'Upravit akci' : 'Nová akce')

@section('content')
    <h1>{{ $event->exists ? 'Upravit akci' : 'Nová akce' }}</h1>

    {{-- nova akce jde na POST /events, uprava na PUT /events/{id} --}}
    <form class="box" method="post" action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}">
        @csrf
        {{-- html formular umi jen GET/POST, @method('PUT') to "obejde" skrytym polem --}}
        @if ($event->exists) @method('PUT') @endif

        <label><span>Název</span>
            {{-- old('title', ...) = co uzivatel napsal, jinak hodnota z db --}}
            <input name="title" value="{{ old('title', $event->title) }}">
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </label>
        <label><span>Místo</span>
            <input name="location" value="{{ old('location', $event->location) }}">
            @error('location') <span class="error">{{ $message }}</span> @enderror
        </label>
        <label><span>Začátek</span>
            {{-- datetime-local chce format 2026-12-24T18:00 --}}
            <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}">
            @error('starts_at') <span class="error">{{ $message }}</span> @enderror
        </label>
        <label><span>Kapacita</span>
            <input type="number" name="capacity" min="1" value="{{ old('capacity', $event->capacity) }}">
            @error('capacity') <span class="error">{{ $message }}</span> @enderror
        </label>
        <label class="check">
            <input type="checkbox" name="published" value="1" @checked(old('published', $event->published))>
            Publikovat (zobrazit ve veřejném programu)
        </label>

        <div class="actions">
            <button class="btn">Uložit</button>
            <a class="btn ghost" href="{{ $event->exists ? route('events.show', $event) : route('events.index') }}">Zpět</a>
        </div>
    </form>
@endsection

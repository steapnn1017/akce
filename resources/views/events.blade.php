{{-- sprava akci: tabulka vsech akci vcetne neverejnych a probehlych --}}
@extends('layout')
@section('title', 'Správa akcí')

@section('content')
    <h1>Správa akcí</h1>

    <div class="box table">
        <table>
            <tr><th>Název</th><th>Místo</th><th>Začátek</th><th>Registrace</th><th>Stav</th><th></th></tr>
            @forelse ($events as $event)
                <tr>
                    <td><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></td>
                    <td>{{ $event->location }}</td>
                    <td>{{ $event->starts_at->format('j. n. Y H:i') }}</td>
                    {{-- registrations_count spocital withCount() v controlleru --}}
                    <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                    {{-- stav: verejna / skryta / uz probehla --}}
                    <td class="muted">{{ $event->isPublic() ? 'Veřejná' : ($event->published ? 'Proběhla' : 'Skrytá') }}</td>
                    <td><a href="{{ route('events.edit', $event) }}">Upravit</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Zatím žádné akce.</td></tr>
            @endforelse
        </table>
    </div>
@endsection

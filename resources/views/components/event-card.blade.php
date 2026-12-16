{{-- blade komponenta karty akce, pouziti: <x-event-card :event="$event" />
     @props rika, jaka data komponenta dostane --}}
@props(['event'])

@php
    // spocitame jednou, at se db neptame vickrat
    $free = $event->freeSpots();
    // kolik procent je obsazeno (pro prouzek dole)
    $percent = round(($event->capacity - $free) / $event->capacity * 100);
@endphp

<a href="{{ route('events.show', $event) }}" class="card">
    {{-- datum nahore malym pismem --}}
    <span class="date">{{ $event->starts_at->format('j. n. Y · H:i') }}</span>
    <strong class="title">{{ $event->title }}</strong>
    <span class="muted">{{ $event->location }}</span>

    {{-- zbyvajici kapacita: cervene kdyz plno --}}
    <span class="spots {{ $free ? '' : 'full' }}">
        {{ $free ? "Zbývá $free z $event->capacity míst" : 'Obsazeno' }}
    </span>
    {{-- prouzek obsazenosti, sirka = procenta --}}
    <span class="bar"><span style="width: {{ $percent }}%"></span></span>
</a>

{{-- @once = styl karty se vlozi do stranky jen jednou, i kdyz je karet vic --}}
@once
<style>
    .card { display:flex; flex-direction:column; gap:4px; background:var(--card); border:1px solid var(--line); border-radius:16px; padding:18px; text-decoration:none; transition:border-color .2s, transform .2s; }
    .card:hover { border-color:var(--muted); transform:translateY(-2px); }
    .card .date { font-size:13px; color:var(--muted); text-transform:uppercase; letter-spacing:.04em; }
    .card .title { font-size:20px; line-height:1.25; }
    .card .spots { margin-top:12px; font-size:14px; color:var(--ok); } .card .spots.full { color:var(--bad); }
    .card .bar { height:4px; background:var(--line); border-radius:4px; overflow:hidden; } .card .bar span { display:block; height:100%; background:var(--text); }
    @media (prefers-reduced-motion: reduce) { .card { transition:none; } .card:hover { transform:none; } }
</style>
@endonce

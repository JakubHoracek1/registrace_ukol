{{-- Anonymní Blade komponenta řádku/karty akce – použití: <x-event-card :event="$event" />.
     Responzivní: na mobilu se prvky skládají pod sebe, od 720 px jsou ve třech sloupcích (datum | informace | kapacita). --}}
@props(['event'])

@php
    // registrations_count přichází z withCount() v kontroleru (bez dalšího dotazu); jinak dopočítáme
    $taken = $event->registrations_count ?? $event->registrations()->count();
    $remaining = max(0, $event->capacity - $taken);
    $percent = $event->capacity > 0 ? min(100, round($taken / $event->capacity * 100)) : 0;
    $date = $event->starts_at->copy()->locale('cs');
@endphp

<article class="event">
    <div class="event-date" aria-hidden="true">
        <span class="day">{{ $date->day }}</span>
        <span class="mon">{{ $date->translatedFormat('M') }}</span>
    </div>

    <div>
        <h3><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3>
        <div class="event-meta">
            <span>{{ $event->location }}</span>
            <span>{{ $date->translatedFormat('l j. n. Y, H:i') }}</span>
        </div>
    </div>

    <div class="event-side">
        @if ($remaining === 0)
            <span class="status full">Obsazeno</span>
        @else
            <span class="status ok">Zbývá {{ $remaining }} z {{ $event->capacity }}</span>
        @endif
        <div class="bar" title="Obsazenost {{ $percent }} %"><i style="width: {{ $percent }}%"></i></div>
        <a class="btn ghost small" href="{{ route('events.show', $event) }}">{{ $remaining === 0 ? 'Detail' : 'Registrovat' }}</a>
    </div>
</article>

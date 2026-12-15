{{-- Anonymní Blade komponenta karty akce – použití: <x-event-card :event="$event" />. Responzivní vzhled řeší mřížka .grid v layoutu. --}}
@props(['event'])

@php
    $remaining = max(0, $event->capacity - ($event->registrations_count ?? $event->registrations()->count()));
@endphp

<article class="card">
    <div>
        @if ($remaining === 0)
            <span class="badge full">Obsazeno</span>
        @else
            <span class="badge ok">Volno: {{ $remaining }} / {{ $event->capacity }}</span>
        @endif
    </div>
    <h3><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3>
    <div class="meta">📍 {{ $event->location }}</div>
    <div class="meta">🕒 {{ $event->starts_at->format('j. n. Y H:i') }}</div>
    <div style="margin-top:auto; padding-top:8px;">
        <a class="btn" href="{{ route('events.show', $event) }}">{{ $remaining === 0 ? 'Detail' : 'Detail a registrace' }}</a>
    </div>
</article>

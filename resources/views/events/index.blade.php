{{-- Veřejný seznam: filtr (měsíc + místo, metoda GET) a seznam akcí přes komponentu <x-event-card>. --}}
@extends('layouts.app')
@section('title', 'Program')
@section('content')
    <div class="page-head">
        <p class="eyebrow">Program</p>
        <h1>Nadcházející akce</h1>
        <p class="lead">Vyberte si akci a zaregistrujte se. Počet míst je omezený.</p>
    </div>

    {{-- Filtr se odesílá metodou GET, takže odkaz s filtrem jde sdílet; hodnoty se vrací zpět do polí --}}
    <form method="GET" action="{{ route('events.index') }}" class="filters">
        <div>
            <label for="month">Měsíc</label>
            <input type="month" id="month" name="month" value="{{ $month }}">
        </div>
        <div>
            <label for="location">Místo</label>
            <input type="text" id="location" name="location" value="{{ $location }}" list="locations" placeholder="např. Praha">
            <datalist id="locations">
                @foreach ($locations as $loc)
                    <option value="{{ $loc }}">
                @endforeach
            </datalist>
        </div>
        <div class="actions">
            <button class="btn" type="submit">Filtrovat</button>
            @if ($month || $location)
                <a class="btn ghost" href="{{ route('events.index') }}">Zrušit</a>
            @endif
        </div>
    </form>

    @if ($events->isEmpty())
        <p class="empty">Žádné akce neodpovídají zadání.</p>
    @else
        <div class="event-list">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
        <div class="pagination">{{ $events->links() }}</div>
    @endif
@endsection

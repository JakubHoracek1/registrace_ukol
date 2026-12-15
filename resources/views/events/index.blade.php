{{-- Veřejný seznam: filtr (měsíc + místo, metoda GET) a mřížka karet <x-event-card>. --}}
@extends('layouts.app')
@section('title', 'Nadcházející akce')
@section('content')
    <h1>Nadcházející akce</h1>

    <form method="GET" action="{{ route('events.index') }}" class="panel filters">
        <div>
            <label for="month" style="margin-top:0">Měsíc</label>
            <input type="month" id="month" name="month" value="{{ $month }}">
        </div>
        <div>
            <label for="location" style="margin-top:0">Místo</label>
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
                <a class="btn secondary" href="{{ route('events.index') }}">Zrušit</a>
            @endif
        </div>
    </form>

    @if ($events->isEmpty())
        <p class="empty">Žádné akce neodpovídají zadání.</p>
    @else
        <div class="grid">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
        <div class="pagination">{{ $events->links() }}</div>
    @endif
@endsection

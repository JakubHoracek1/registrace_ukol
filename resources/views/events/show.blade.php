{{-- Veřejný detail akce: zbývající kapacita a registrační formulář (po naplnění nebo po skončení akce se formulář nezobrazí). --}}
@extends('layouts.app')
@section('title', $event->title)
@section('content')
    @php
        $remaining = $event->remainingCapacity();
        $upcoming = $event->isUpcoming();
    @endphp
    <p><a href="{{ route('events.index') }}">← Zpět na seznam</a></p>
    <div class="panel">
        <h1>{{ $event->title }}</h1>
        <p class="meta">📍 {{ $event->location }}<br>🕒 {{ $event->starts_at->format('j. n. Y H:i') }}</p>
        <p>
            Kapacita: <strong>{{ $event->capacity }}</strong> ·
            @if ($remaining === 0)
                <span class="badge full">Obsazeno</span>
            @else
                <span class="badge ok">Zbývá {{ $remaining }} {{ $remaining === 1 ? 'místo' : ($remaining < 5 ? 'místa' : 'míst') }}</span>
            @endif
        </p>
    </div>

    <div class="panel">
        <h2>Registrace</h2>
        @error('registration')
            <div class="alert err">{{ $message }}</div>
        @enderror

        @if (! $upcoming)
            <p class="meta">Tato akce již proběhla, registrace je uzavřena.</p>
        @elseif ($remaining === 0)
            <p class="alert err">Kapacita akce je naplněna, registrace je uzavřena.</p>
        @else
            <form method="POST" action="{{ route('registrations.store', $event) }}">
                @csrf
                <label for="name">Jméno</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror

                <p><button class="btn" type="submit">Registrovat se</button></p>
            </form>
        @endif
    </div>
@endsection

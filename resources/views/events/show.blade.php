{{-- Veřejný detail akce: informace vlevo, registrační formulář vpravo.
     Po naplnění kapacity nebo po skončení akce se formulář nahradí hláškou. --}}
@extends('layouts.app')
@section('title', $event->title)
@section('content')
    @php
        $remaining = $event->remainingCapacity();
        $upcoming = $event->isUpcoming();
        $date = $event->starts_at->copy()->locale('cs');
    @endphp

    <a class="back" href="{{ route('events.index') }}">&larr; Zpět na program</a>

    <div class="detail">
        <div>
            <p class="eyebrow">{{ $date->translatedFormat('j. F Y') }}</p>
            <h1>{{ $event->title }}</h1>

            <dl class="facts">
                <div><dt>Místo</dt><dd>{{ $event->location }}</dd></div>
                <div><dt>Začátek</dt><dd>{{ $date->translatedFormat('l j. n. Y, H:i') }}</dd></div>
                <div><dt>Kapacita</dt><dd>{{ $event->capacity }}</dd></div>
                <div>
                    <dt>Volná místa</dt>
                    <dd>
                        @if ($remaining === 0)
                            <span class="status full">Obsazeno</span>
                        @else
                            {{-- české skloňování: 1 místo, 2–4 místa, 5 a více míst --}}
                            <span class="status ok">{{ $remaining }} {{ $remaining === 1 ? 'místo' : ($remaining < 5 ? 'místa' : 'míst') }}</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <aside class="panel">
            <h2>Registrace</h2>

            {{-- Chyba, která nepatří k žádnému poli (plná kapacita, akce už proběhla) --}}
            @error('registration')
                <div class="alert err">{{ $message }}</div>
            @enderror

            @if (! $upcoming)
                <p class="muted">Tato akce již proběhla, registrace je uzavřena.</p>
            @elseif ($remaining === 0)
                <p class="muted">Kapacita akce je naplněna, registrace je uzavřena.</p>
            @else
                <form method="POST" action="{{ route('registrations.store', $event) }}">
                    @csrf
                    <div class="field">
                        <label for="name">Jméno</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn" type="submit">Registrovat se</button>
                </form>
            @endif
        </aside>
    </div>
@endsection

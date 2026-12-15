{{-- Správa: tabulka všech akcí (i nepublikovaných) s tlačítky Upravit a Smazat. --}}
@extends('layouts.app')
@section('title', 'Správa akcí')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
        <h1>Správa akcí</h1>
        <a class="btn" href="{{ route('events.create') }}">+ Nová akce</a>
    </div>

    @if ($events->isEmpty())
        <p class="empty">Zatím žádné akce.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Název</th><th>Místo</th><th>Začátek</th><th>Registrace</th><th>Stav</th><th></th></tr></thead>
                <tbody>
                @foreach ($events as $event)
                    <tr>
                        <td><a href="{{ route('events.edit', $event) }}">{{ $event->title }}</a></td>
                        <td>{{ $event->location }}</td>
                        <td>{{ $event->starts_at->format('j. n. Y H:i') }}</td>
                        <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                        <td>
                            @if ($event->published) <span class="badge ok">Publikováno</span>
                            @else <span class="badge draft">Koncept</span> @endif
                        </td>
                        <td class="actions">
                            <a class="btn secondary" href="{{ route('events.edit', $event) }}">Upravit</a>
                            <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Opravdu smazat akci včetně registrací?')">
                                @csrf @method('DELETE')
                                <button class="btn danger" type="submit">Smazat</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $events->links() }}</div>
    @endif
@endsection

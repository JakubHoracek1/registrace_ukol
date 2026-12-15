{{-- Stránka úpravy akce + seznam registrovaných návštěvníků. --}}
@extends('layouts.app')
@section('title', 'Upravit akci')
@section('content')
    <h1>Upravit akci</h1>
    <form method="POST" action="{{ route('events.update', $event) }}" class="panel">
        @method('PUT')
        @include('events._form')
    </form>

    <h2>Registrace ({{ $event->registrations->count() }} / {{ $event->capacity }})</h2>
    @if ($event->registrations->isEmpty())
        <p class="empty">Zatím nikdo není registrován.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Jméno</th><th>E-mail</th><th>Registrován</th></tr></thead>
                <tbody>
                @foreach ($event->registrations as $r)
                    <tr><td>{{ $r->name }}</td><td>{{ $r->email }}</td><td>{{ $r->registered_at->format('j. n. Y H:i') }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection

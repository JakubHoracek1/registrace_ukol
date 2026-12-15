{{-- Stránka úpravy akce + seznam registrovaných návštěvníků. --}}
@extends('layouts.app')
@section('title', 'Upravit akci')
@section('content')
    <a class="back" href="{{ route('events.manage') }}">&larr; Zpět na správu</a>
    <div class="page-head"><p class="eyebrow">Správa</p><h1>Upravit akci</h1></div>
    {{-- PUT se v HTML formuláři simuluje přes @method('PUT') --}}
    <form method="POST" action="{{ route('events.update', $event) }}" class="form-wrap">
        @method('PUT')
        @include('events._form')
    </form>

    <h2 style="margin-top:56px">Registrace ({{ $event->registrations->count() }} / {{ $event->capacity }})</h2>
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

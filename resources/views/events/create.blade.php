{{-- Stránka pro vytvoření nové akce. --}}
@extends('layouts.app')
@section('title', 'Nová akce')
@section('content')
    <h1>Nová akce</h1>
    <form method="POST" action="{{ route('events.store') }}" class="panel">
        @include('events._form')
    </form>
@endsection

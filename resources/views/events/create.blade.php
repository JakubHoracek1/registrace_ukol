{{-- Stránka pro vytvoření nové akce. --}}
@extends('layouts.app')
@section('title', 'Nová akce')
@section('content')
    <a class="back" href="{{ route('events.manage') }}">&larr; Zpět na správu</a>
    <div class="page-head"><p class="eyebrow">Správa</p><h1>Nová akce</h1></div>
    <form method="POST" action="{{ route('events.store') }}" class="form-wrap">
        @include('events._form')
    </form>
@endsection

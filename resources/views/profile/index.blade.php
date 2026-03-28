@extends('layouts.app', ['pageTitle' => 'Profilo'])

@section('content')
<div class="card stack">
    <div style="font-weight:700; font-size:18px;">{{ auth()->user()->name }}</div>
    <div class="muted">{{ auth()->user()->email }}</div>
    <div class="divider"></div>
    <div class="muted">Ruolo: <strong>{{ auth()->user()->role }}</strong></div>
    <div class="muted">Studio: {{ auth()->user()->studio_name ?: '-' }}</div>
    <div class="muted">Telefono: {{ auth()->user()->phone ?: '-' }}</div>
</div>
@endsection

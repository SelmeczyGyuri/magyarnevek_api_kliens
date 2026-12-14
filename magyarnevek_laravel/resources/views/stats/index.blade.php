@extends('layout')

@section('title', 'Statisztika - Magyar nevek')

@section('content')

@php
    $sexLabels = [1 => 'Férfi', 2 => 'Női', 3 => 'Uniszex'];
    $hasFilter = collect(request()->all())->contains(fn ($v) => $v !== null && $v !== '');
@endphp

<h1>Névstatisztika</h1>

<form action="{{ route('stats.index') }}" method="GET" class="search-form">
    <input type="text" name="name" value="{{ request('name') }}" placeholder="Név(ek), pl. Anna,Péter">
    <input type="text" name="year" value="{{ request('year') }}" placeholder="Év vagy tartomány (2020 / 1995-1999)">
    <input type="text" name="compare" value="{{ request('compare') }}" placeholder="Összehasonlítás (pl. 2020,2021)">

    <select name="sex" onchange="this.form.submit()">
        <option value="">Minden nem</option>
        @foreach($sexLabels as $value => $label)
            <option value="{{ $value }}" {{ (string) request('sex') === (string) $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <input type="number" name="limit" value="{{ request('limit') }}" placeholder="Max. találat" min="1" max="20">

    <button type="submit">🔍 Keresés</button>
    @if($hasFilter)
        <a href="{{ route('stats.index') }}">✕ Törlés</a>
    @endif
</form>

@if(!$searched)
    <p class="muted">Adj meg legalább egy szűrőt, például egy nevet vagy egy évet.</p>
@else
    <table class="table">
        <thead>
            <tr>
                <th>Név</th>
                <th>Év</th>
                <th>Első keresztnévként</th>
                <th>Második keresztnévként</th>
                <th>Nem</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stats as $stat)
                <tr>
                    <td><a href="{{ route('names.show', $stat->name) }}">{{ $stat->name }}</a></td>
                    <td>{{ $stat->year ?? '-' }}</td>
                    <td>{{ $stat->first ?? '-' }}</td>
                    <td>{{ $stat->middle ?? '-' }}</td>
                    <td>{{ $sexLabels[$stat->sex ?? 0] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Nincs találat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endif

@endsection
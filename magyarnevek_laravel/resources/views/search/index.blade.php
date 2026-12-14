@extends('layout')

@section('title', 'Keresés - Magyar nevek')

@section('content')

@php
    $sexLabels = [1 => 'Férfi', 2 => 'Női', 3 => 'Uniszex'];
    $groups = [0, 1, 2, 3, 4, 100, 200];
    $hasFilter = collect(request()->except('pageToken'))->contains(fn ($v) => $v !== null && $v !== '');
@endphp

<h1>Részletes keresés</h1>

<form action="{{ route('search.index') }}" method="GET" class="search-form">

    <fieldset>
        <legend>Alapok</legend>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Keresés névben és leírásban...">

        <select name="sex">
            <option value="">Minden nem</option>
            @foreach($sexLabels as $value => $label)
                <option value="{{ $value }}" {{ (string) request('sex') === (string) $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select name="certificate">
            <option value="">Anyakönyvezhetőség</option>
            <option value="true" {{ request('certificate') === 'true' ? 'selected' : '' }}>Anyakönyvezhető</option>
            <option value="false" {{ request('certificate') === 'false' ? 'selected' : '' }}>Nem anyakönyvezhető</option>
        </select>

        <select name="group">
            <option value="">Minden csoport</option>
            @foreach($groups as $group)
                <option value="{{ $group }}" {{ (string) request('group') === (string) $group ? 'selected' : '' }}>{{ $group }}. csoport</option>
            @endforeach
        </select>
    </fieldset>

    <fieldset>
        <legend>Név alakja</legend>
        <input type="text" name="nameStart" value="{{ request('nameStart') }}" placeholder="Ezzel kezdődik">
        <input type="text" name="nameEnd" value="{{ request('nameEnd') }}" placeholder="Ezzel végződik">
        <input type="text" name="descContains" value="{{ request('descContains') }}" placeholder="A leírás tartalmazza">
        <input type="number" name="syllableMin" value="{{ request('syllableMin') }}" placeholder="Szótag min." min="1">
        <input type="number" name="syllableMax" value="{{ request('syllableMax') }}" placeholder="Szótag max." min="1">
    </fieldset>

    <fieldset>
        <legend>Magánhangzó-harmónia</legend>
        <label><input type="checkbox" name="vhLow" value="true" {{ request('vhLow') ? 'checked' : '' }}> Mély</label>
        <label><input type="checkbox" name="vhMixed" value="true" {{ request('vhMixed') ? 'checked' : '' }}> Vegyes</label>
        <label><input type="checkbox" name="vhHigh" value="true" {{ request('vhHigh') ? 'checked' : '' }}> Magas</label>
    </fieldset>

    <fieldset>
        <legend>Betűk</legend>
        <input type="text" name="containVowels" value="{{ request('containVowels') }}" placeholder="Magánhangzók (pl. a,e)">
        <label><input type="checkbox" name="containVowelsOnly" value="true" {{ request('containVowelsOnly') ? 'checked' : '' }}> Csak ezek</label>
        <input type="text" name="containConsonants" value="{{ request('containConsonants') }}" placeholder="Mássalhangzók (pl. r,cs)">
        <label><input type="checkbox" name="containConsonantsOnly" value="true" {{ request('containConsonantsOnly') ? 'checked' : '' }}> Csak ezek</label>
    </fieldset>

    <fieldset>
        <legend>Névnap tartománya</legend>
        <input type="text" name="namedayFrom" value="{{ request('namedayFrom') }}" placeholder="Kezdete (pl. 3-15)">
        <input type="text" name="namedayTo" value="{{ request('namedayTo') }}" placeholder="Vége (pl. 8-20)">
    </fieldset>

    <button type="submit">🔍 Keresés</button>
    @if($hasFilter)
        <a href="{{ route('search.index') }}">✕ Törlés</a>
    @endif
</form>

@if(!$searched)
    <p class="muted">Adj meg legalább egy szűrőt a kereséshez.</p>
@else
    <table class="table">
        <thead>
            <tr>
                <th>Név</th>
                <th>Nem</th>
                <th>Kiejtés</th>
                <th>Anyakönyvezhető</th>
                <th>Csoport</th>
                <th>Leírás</th>
            </tr>
        </thead>
        <tbody>
            @forelse($names as $name)
                <tr>
                    <td><a href="{{ route('names.show', $name->name) }}">{{ $name->name }}</a></td>
                    <td>{{ $sexLabels[$name->sex ?? 0] ?? '-' }}</td>
                    <td>{{ $name->phonetic ?? '-' }}</td>
                    <td>{{ !empty($name->certificate) ? '✔' : '✘' }}</td>
                    <td>{{ $name->group ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($name->description ?? '', 80) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Nincs találat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div id="paginator">
        @if(request('pageToken'))
            <a href="javascript:history.back()">⬅ Előző</a>
        @endif

        @if($nextToken)
            <a href="{{ route('search.index', array_merge(request()->except('pageToken'), ['pageToken' => $nextToken])) }}">Következő ➡</a>
        @endif
    </div>
@endif

@endsection
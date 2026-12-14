@extends('layout')

@section('title', $entity->name . ' - Magyar nevek')

@section('content')

@php
    $sexLabels = [1 => 'Férfi', 2 => 'Női', 3 => 'Uniszex'];
    $sexClasses = [1 => 'male', 2 => 'female', 3 => 'unisex'];
    $formLabels = ['latin' => 'Latin', 'cyrillic' => 'Cirill', 'greek' => 'Görög'];
@endphp

<h1>
    {{ $entity->name }}
    <span class="badge badge-{{ $sexClasses[$entity->sex ?? 0] ?? 'unisex' }}">{{ $sexLabels[$entity->sex ?? 0] ?? '-' }}</span>
</h1>

<p><a href="{{ route('names.index') }}">⬅ Vissza a nevekhez</a></p>

<div class="card">
    <table class="table">
        <tbody>
            <tr>
                <td>Kiejtés</td>
                <td>{{ $entity->phonetic ?? '-' }}</td>
            </tr>
            <tr>
                <td>Anyakönyvezhető</td>
                <td>{{ !empty($entity->certificate) ? '✔ Igen' : '✘ Nem' }}</td>
            </tr>
            <tr>
                <td>Csoport</td>
                <td>{{ $entity->group ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</div>

@if(!empty($entity->description))
    <h2>Leírás</h2>
    <p>{{ $entity->description }}</p>
@endif

@if(!empty($entity->descriptionEnglish))
    <h2>Description</h2>
    <p class="muted">{{ $entity->descriptionEnglish }}</p>
@endif

<h2>Névnapok</h2>

@if(count($namedays) > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Dátum</th>
                <th>Típus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($namedays as $day)
                <tr>
                    <td>{{ $day->hu }}</td>
                    <td>{{ !empty($day->main) ? 'Fő névnap' : 'Egyéb névnap' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p class="muted">Ehhez a névhez nincs névnap.</p>
@endif

<h2>Történelmi névformák</h2>

@php $hasForms = false; @endphp
@if($forms)
    <table class="table">
        <thead>
            <tr>
                <th>Írásrendszer</th>
                <th>Alakok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($formLabels as $key => $label)
                @if(!empty($forms->$key))
                    @php $hasForms = true; @endphp
                    <tr>
                        <td>{{ $label }}</td>
                        <td>{{ implode(', ', $forms->$key) }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
@endif

@if(!$hasForms)
    <p class="muted">Ehhez a névhez nincs történelmi névforma.</p>
@endif

@endsection
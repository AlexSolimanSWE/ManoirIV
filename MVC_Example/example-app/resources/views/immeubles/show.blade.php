@extends('layouts.app')

@section('content')

<h2 style="text-align: center;">{{ $immeuble->nom }}</h2> 

<div class="container mt-4">
    <div class="card mb-4">
        <div class="card-header">{{ $immeuble->adresse }}</div>
        <div class="card-body">
            <p>Étages: {{ $immeuble->etages }}</p>
            <p>Garages: {{ $immeuble->garages }}</p>
            <p>Nombre de copropriétaires: {{ $immeuble->population}}</p>
            <a href="{{ route('immeubles.appartements.index', $immeuble->id) }}" class="btn btn-primary">Voir les appartements</a>    
        </div>
    </div>
</div>

@if(auth()->user() && auth()->user()->role === 'admin')
    <div style="text-align: center;">
        <a href="{{ route('immeubles.edit', $immeuble->id) }}" class="btn btn-primary">Modifier</a>
    </div>

    <div style="text-align: center;">
        <form action="{{ route('immeubles.destroy', $immeuble->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger mt-4">Supprimer</button>
        </form>
    </div>
@endif

<div style="text-align: center;">
    <a href="{{ route('immeubles.index') }}" class="btn btn-primary mt-4">Retour au immeubles</a>
</div>
@endsection


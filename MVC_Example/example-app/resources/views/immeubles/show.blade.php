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
        </div>
    </div>
</div>

<div style="text-align: center;">
    <a href="{{ route('immeubles.index') }}" class="btn btn-primary mt-4">Retour au immeubles</a>
</div>
@endsection


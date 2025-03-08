@extends('layouts.app')

@section('content')

<h1 style="text-align: center;">Appartement {{ $appartement->name}} de l'immeuble {{ $immeuble->nom }}</h1>

<div class="container mt-4">
    <div class="card mb-4">
        <div class="card-header">{{ $appartement->name }}</div>
        <div class="card-body">
            <p>Étage: {{ $appartement->etage }}</p>
            <p>Nombre de pièces: {{ $appartement->nb_pieces }}</p>
            <p>Balcon: {{ $appartement->balcon ? 'Oui' : 'Non' }}</p>
            <p>Disponible: {{ $appartement->available ? 'Oui' : 'Non' }}</p>

        @if ($appartement->available)
        <div class="text-center mt-3">
            <form action="{{ route('appartements.apply', $appartement->id) }}" method="POST">
            @csrf
                <button type="submit" class="btn btn-success">Postuler</button>
            </form>
        </div>
        @endif
        </div>
    </div>
</div>

@endsection
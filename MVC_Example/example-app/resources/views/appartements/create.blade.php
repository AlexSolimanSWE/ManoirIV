@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="text-center">Ajouter un Appartement</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('appartements.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Numéro d'appartement</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="etage" class="form-label">Étage</label>
                <input type="number" id="etage" name="etage" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nb_pieces" class="form-label">Nombre de pièces</label>
                <input type="number" id="nb_pieces" name="nb_pieces" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label for="balcon" class="form-label">Balcon</label>
                <select id="balcon" name="balcon" class="form-control" required>
                    <option value="1">Oui</option>
                    <option value="0">Non</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="available" class="form-label">Disponible</label>
                <select id="available" name="available" class="form-control" required>
                    <option value="1">Oui</option>
                    <option value="0">Non</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="immeuble_id" class="form-label">Immeuble</label>
                <select id="immeuble_id" name="immeuble_id" class="form-control" required>
                    <option value="">Sélectionner un immeuble</option>
                    @foreach ($immeubles as $immeuble)
                        <option value="{{ $immeuble->id }}">{{ $immeuble->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success">Ajouter</button>
            </div>
        </form>
    </div>
@endsection
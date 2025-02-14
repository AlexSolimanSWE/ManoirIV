@extends('layouts.app')

@section('content')

<h1 style="text-align: center;">Immeubles</h1>
<div class="container mt-4">
    @foreach ($immeubles as $immeuble)
        <a href="{{ route('immeubles.show', $immeuble->id) }}">
            <div class="card mb-4">
                <div class="card-header">{{ $immeuble->nom }}</div>
                <div class="card-body">
                    <p>{{ $immeuble->adresse }}</p>
                </div>
            </div>
        </a>
    @endforeach

    @if(auth()->check() && auth()->user()->role == 'admin') 
    <div style="text-align: center;">
        <a href="{{ route('immeubles.create') }}" class="btn btn-primary mt-4">Ajouter un immeuble</a>
    </div>
    @endif
</div>

@endsection

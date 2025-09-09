@extends('layouts.app')

@section('content')
<h1 style="text-align: center;">Résultats de recherche pour "{{ $query }}"</h1>

@if ($searchResults->isEmpty())
    <p>Aucun fichier trouvé.</p>
@else
<div class="container mt-4">
    <ul id="fileContainer" class="list-unstyled">
        @foreach ($searchResults as $file)
            <li class="file-item mb-2">
                <a href="{{ url( $file->path) }}" target="_blank" class="document-link" style="text-decoration: underline; color: blue;">
                    {{ $file->title }} ({{ ucfirst($file->category) }})
                </a>
            </li>
        @endforeach
    </ul>
@endif
</div>

<a href="{{ url('/files') }}">
    <img src="{{ asset('assets/logos/return.png') }}" alt="Retour" style="width: 50px; height: 50px; margin-left: 10px;">
    </a>
@endsection

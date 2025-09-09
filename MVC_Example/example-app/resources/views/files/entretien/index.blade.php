@extends('layouts.app')

@section('content')
    <h1 style="text-align: center;">Documents - {{ ucfirst($category) }}</h1>

    <div class="container mt-4">
        @if($files->isEmpty())
            <p>Aucun document disponible dans cette catégorie.</p>
        @else
            <ul id="fileContainer" class="list-unstyled">
                @foreach ($files as $file)
                    <li class="file-item mb-2">
                        <a href="{{ route('file.view', $file->id) }}" target="_blank" class="document-link" style="text-decoration: underline; color: blue;">
                            {{ $file->title }}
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

@extends('layouts.app')

@section('content')
    <h1 style="text-align: center;">Documents - {{ ucfirst($category) }}</h1>
   

    <div class="container mt-4">
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Chercher un document"> 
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
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                document.getElementById('searchInput').addEventListener('keyup', function() {
                    let filter = this.value.toLowerCase();
                    let items = document.querySelectorAll('.file-item');
        
                    items.forEach(item => {
                        let title = item.textContent.toLowerCase();
                        if (title.includes(filter)) {
                            item.style.display = 'block'; 
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        </script>

@endsection

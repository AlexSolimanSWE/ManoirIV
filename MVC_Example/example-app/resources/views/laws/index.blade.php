@extends('layouts.app')

@section('content')

<h1 style="text-align: center;">La copropriété et la loi</h1>
<div class="container mt-4">
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Chercher un document"> 

    <ul id="fileContainer" class="list-unstyled">
        @foreach ($laws as $law)
        <li class="file-item mb-2">
            <a href="{{ asset($law->path) }}" target="_blank" class="document-link" style="text-decoration: underline; color: blue;">
                {{ $law->id . ' - ' . $law->title }}
            </a>
        </li>
        @endforeach
    </ul>
</div>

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

@extends('layouts.app')

@section('content')

<h1 style="text-align: center;">Terminologie en copropriété</h1>
<div class="container mt-4">
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Chercher un terme"> 

    <ul id="fileContainer" class="list-unstyled">
        @foreach ($terminologies as $terminology)
        <li class="terminology-item mb-2">
            <a target="_blank" class="document-link" style="text-decoration: underline; color: rgb(0, 0, 0);">
                {{ $terminology->name }}
            </a>
            <p class="text" style="color: rgb(0, 0, 0); text-decoration: none; margin: 0;">
                {{ $terminology->description }}
            </p>
        </li>  
        @endforeach
    </ul>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let items = document.querySelectorAll('.terminology-item');

            items.forEach(item => {
                let title = item.querySelector('.document-link').textContent.toLowerCase();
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

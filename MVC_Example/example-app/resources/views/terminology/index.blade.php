@extends('layouts.app')

@section('content')
<div class="container content-box">
<h1 style="text-align: center;">Terminologie en copropriété</h1>
<div class="container mt-4">
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Chercher un terme"> 

    <ul id="fileContainer" class="list-unstyled">
        @foreach ($terminologies as $terminology)
        <li class="terminology-item mb-2">
            <a target="_blank" class="document-link" style="text-decoration: underline; color: rgb(255, 255, 255);">
                {{ $terminology->name }}
            </a>
            <p class="text" style="color: rgb(248, 248, 248); text-decoration: none; margin: 0;">
                {{ $terminology->description }}
            </p>
        </li>  
        @endforeach
    </ul>
</div>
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
<style>
body {
    margin: 0;
    padding: 0;
    background: url('{{ asset("assets/manoir3.png") }}') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
}

.content-box {
    background: rgba(37, 34, 34, 0.8);
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    color: white; 
}

.document-link {
    color: #add8ff; 
    text-decoration: underline;
}

.document-link:hover {
    color: #ffffff; 
}
</style>

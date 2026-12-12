@extends('layouts.app')

@section('content')
<div class="container content-box">
    <h1 style="text-align: center;">La copropriété et la loi</h1>
    <div class="container mt-4">
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Chercher un document"> 
        @if($laws->isEmpty())
            <p>Aucun document disponible dans cette catégorie.</p>
        @else
            <ul id="fileContainer" class="list-unstyled">
                @foreach ($laws as $law)
                    <li class="file-item mb-2">
                        <a href="{{ route('law.view', $law->id) }}" target="_blank" class="document-link">
                            {{ $law->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let items = document.querySelectorAll('.file-item');

            items.forEach(item => {
                let title = item.textContent.toLowerCase();
                item.style.display = title.includes(filter) ? 'block' : 'none';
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

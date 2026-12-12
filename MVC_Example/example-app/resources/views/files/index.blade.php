@extends('layouts.app')

@section('content')

<?php
$categories = ['general', 'entretien', 'finances', 'comportement'];
$selectedCategory = request('category', 'Tous'); 
$searchQuery = request('query', ''); 
?>
<div class="container content-box">
<h1 style="text-align: center;">Catégories de Documents</h1>

<div class="container">
    <div class="row">    
        <div class="col-xs-8 col-xs-offset-2">
            <form method="GET" action="{{ route('files.search') }}"> 
                <div class="input-group">
                    <div class="input-group-btn search-panel">
                        <select name="category" class="btn btn-default">
                            <option value="Tous" {{ $selectedCategory == 'Tous' ? 'selected' : '' }}>Tous</option>
                            @foreach ($categories as $category)
                                <option value="{{ ucfirst($category) }}" {{ $selectedCategory == ucfirst($category) ? 'selected' : '' }}>
                                    {{ ucfirst($category) }} 
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <input type="text" class="form-control" name="query" id="search" placeholder="Recherchez un fichier" value="{{ $searchQuery }}">
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit">
                            <img src="{{ asset('assets/search.png') }}" alt="Search" height="20" width="20" >
                            <span class="glyphicon glyphicon-search"></span>
                        </button>
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="category-container">
    @foreach ($categories as $category)
        <a href="{{ url('/files/' . $category) }}" class="category">
            <img src="{{ asset('assets/' . $category . '.png') }}" alt="{{ ucfirst($category) }}" width="360" height="240">
           <h2 style="color: white;">{{ ucfirst($category) }}</h2>

        </a>
    @endforeach
</div>
</div>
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
@extends('layouts.app')

@section('content')

<div class="video-container">
    <video autoplay loop muted playsinline>
        <source src="{{ asset('assets/background.webm') }}" type="video/webm">
        Your browser does not support the video tag.
    </video>
</div>

<div class="overlay"></div>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="welcome-container">
        <h1>Bienvenue au Manoir IV</h1>
        <p>Découvrez une communauté chaleureuse. </p>
        @auth
        <a href="{{ route('places.index') }}" class="btn btn-primary mt-4">Voir les alentours</a>
        @else
        <a href="{{ route('login') }}" class="btn btn-secondary mt-4">Se connecter</a>
        @endauth
    </div>
</div>

@endsection

@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html>

<head>
    <title>Contactez-nous</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
</head>
<div class="container content-box">
<body>
    <div class="container">
        <h1>Contactez-nous</h1>
        <form action="{{ route('contact.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nom:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Courriel:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>
</body>
</div>
</html>
@endsection
<style>
body {
    
    margin: 0;
    padding: 0;
    background: url('{{ asset("assets/manoir1.png") }}') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
}

.content-box {
    
    background: rgba(214, 214, 214, 0.8); /* semi-transparent white */
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    
    
}
</style>
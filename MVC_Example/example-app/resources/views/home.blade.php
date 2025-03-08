@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @auth
                    {{ __('Bienvenue au Manoir IV.') }}

                    @else
                    {{ __('Veuillez vous connecter.') }}
                        
                    @endauth
                </div>
            </div>
            @auth
            <div>
                <a href="{{ route('immeubles.index') }}" class="btn btn-primary mt-4">Voir les immeubles</a>
            </div>
            @endauth
        </div>
        
    </div>
</div>
@endsection

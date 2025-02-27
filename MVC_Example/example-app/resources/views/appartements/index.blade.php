@extends ('layouts.app')

@section ('content')

    <h1>Appartements de l'immeuble {{ $immeuble->nom }}</h1>

    <table class="table">
        <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Étage</th>
                    <th>Nombre de pièces</th>
                    <th>Balcon</th>
                    <th>Disponible</th>
                </tr>
        </thead>
        <tbody>
            @foreach ($appartements as $appartement)
                <tr>
                    <td>
                        <a href="{{ route('appartements.show', ['immeuble' => $immeuble->id, 'appartement' => $appartement->id]) }}">
                            {{ $appartement->name }}
                        </a>
                    </td>
                    <td>{{ $appartement->etage }}</td>
                    <td>{{ $appartement->nb_pieces }}</td>
                    <td>{{ $appartement->balcon  ? 'Oui' : 'Non'}}</td>
                    <td>{{ $appartement->available ? 'Oui' : 'Non'}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
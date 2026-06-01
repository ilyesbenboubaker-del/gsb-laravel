@extends('layouts.master')

@section('content')
    <h1>Liste des rapports de visite</h1>

    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th>Date</th>
            <th>Praticien</th>
            <th>Ville</th>
            <th>Motif</th>
            <th>Bilan</th>
            <th>Médicaments offerts</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($rapports as $rapport)
            <tr>
                <td>{{ $rapport->date_rapport }}</td>
                <td>{{ $rapport->prenom_praticien }} {{ $rapport->nom_praticien }}</td>
                <td>{{ $rapport->ville_praticien }}</td>
                <td>{{ $rapport->motif }}</td>
                <td>{{ $rapport->bilan }}</td>
                <td>
                    <a href="{{ url('/listerOffrir/' . $rapport->id_rapport) }}" class="btn btn-sm btn-info">Voir</a>
                </td>
                <td>
                    <a href="{{ url('/editerRapport/' . $rapport->id_rapport) }}" class="btn btn-sm btn-warning">Modifier</a>
                </td>
                <td>
                    <a href="{{ url('/supprimerRapport/' . $rapport->id_rapport) }}"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Confirmer la suppression de ce rapport et de tous ses médicaments offerts ?');">
                        Supprimer
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

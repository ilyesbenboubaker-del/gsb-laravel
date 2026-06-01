@extends('layouts.master')

@section('content')
    <h1>Médicaments offerts</h1>

    @if(isset($rapport))
        <div class="alert alert-info">
            Rapport du {{ $rapport->date_rapport }} - Motif : {{ $rapport->motif }}
        </div>
    @endif

    <a href="{{ url('/ajouterOffrir/' . $rapport->id_rapport) }}" class="btn btn-success mb-3">+ Ajouter un médicament</a>
    <a href="{{ url('/listerRapports') }}" class="btn btn-secondary mb-3">Retour à la liste</a>

    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th>Médicament</th>
            <th>Famille</th>
            <th>Quantité offerte</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($offres as $offre)
            <tr>
                <td>{{ $offre->nom_commercial }}</td>
                <td>{{ $offre->lib_famille }}</td>
                <td>{{ $offre->qte_offerte }}</td>
                <td>
                    <a href="{{ url('/editerOffrir/' . $offre->id_rapport . '/' . $offre->id_medicament) }}"
                       class="btn btn-sm btn-warning">Modifier</a>
                </td>
                <td>
                    <a href="{{ url('/supprimerOffrir/' . $offre->id_rapport . '/' . $offre->id_medicament) }}"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

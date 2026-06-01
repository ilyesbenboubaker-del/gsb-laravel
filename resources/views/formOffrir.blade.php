@extends('layouts.master')

@section('content')
    @if(isset($offrir) && $offrir)
        <h1>Modification d'un médicament offert</h1>
    @else
        <h1>Ajout d'un médicament offert</h1>
    @endif

    <form method="POST" action="{{ url('/validerOffrir') }}">
        @csrf

        <input type="hidden" name="id_rapport" value="{{ $id_rapport }}">

        <div class="col-md-12 card card-body bg-light">

            <div class="form-group mb-3">
                <label class="col-md-3 form-label">Médicament</label>
                <div class="col-md-6">
                    @if(isset($offrir) && $offrir)
                        <input type="hidden" name="id_medicament" value="{{ $offrir->id_medicament }}">
                        <input type="text" class="form-control" readonly
                               value="{{ $medicaments->firstWhere('id_medicament', $offrir->id_medicament)->nom_commercial ?? '' }}">
                    @else
                        <select name="id_medicament" class="form-control" required>
                            <option value="">-- Choisir un médicament --</option>
                            @foreach ($medicaments as $medicament)
                                <option value="{{ $medicament->id_medicament }}">
                                    {{ $medicament->nom_commercial }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="col-md-3 form-label">Quantité offerte</label>
                <div class="col-md-6">
                    <input type="number" name="qte_offerte" class="form-control" min="1"
                           value="{{ $offrir->qte_offerte ?? 1 }}" required>
                </div>
            </div>

            <hr>

            <div>
                <button type="submit" class="btn btn-primary">Valider</button>
                <a href="{{ url('/listerOffrir/' . $id_rapport) }}" class="btn btn-secondary">Annuler</a>
            </div>

        </div>
    </form>
@endsection

@extends('layouts.master')

@section('content')
    @if(isset($rapport->id_rapport))
        <h1>Modification d'un rapport de visite</h1>
    @else
        <h1>Ajout d'un rapport de visite</h1>
    @endif

    <form method="POST" action="{{ url('/validerRapport') }}">
        @csrf

        <input type="hidden" name="id_rapport" value="{{ $rapport->id_rapport ?? '' }}">

        <div class="col-md-12 card card-body bg-light">

            <div class="form-group mb-3">
                <label class="col-md-3 form-label">Praticien</label>
                <div class="col-md-6">
                    <select name="id_praticien" class="form-control" required>
                        <option value="">-- Choisir un praticien --</option>
                        @foreach ($praticiens as $praticien)
                            <option value="{{ $praticien->id_praticien }}"
                                {{ (isset($rapport->id_praticien) && $rapport->id_praticien == $praticien->id_praticien) ? 'selected' : '' }}>
                                {{ $praticien->prenom_praticien }} {{ $praticien->nom_praticien }} ({{ $praticien->ville_praticien }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="col-md-3 form-label">Date de visite</label>
                <div class="col-md-6">
                    <input type="date" name="date_rapport" class="form-control"
                           value="{{ $rapport->date_rapport ?? '' }}" required>
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="col-md-3 form-label">Motif</label>
                <div class="col-md-6">
                    <input type="text" name="motif" class="form-control" maxlength="100"
                           value="{{ $rapport->motif ?? '' }}" required>
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="col-md-3 form-label">Bilan</label>
                <div class="col-md-9">
                    <textarea name="bilan" class="form-control" rows="3" maxlength="200" required>{{ $rapport->bilan ?? '' }}</textarea>
                </div>
            </div>

            <hr>

            <div>
                <button type="submit" class="btn btn-primary">Valider</button>
                <a href="{{ url('/listerRapports') }}" class="btn btn-secondary">Annuler</a>
            </div>

        </div>
    </form>
@endsection

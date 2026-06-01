@extends('layouts.master')

@section('content')
    <h1>Authentification</h1>

    <form method="POST" action="{{ url('/authentifier') }}">
        @csrf

        <div class="mb-3">
            <label for="login" class="form-label">Identifiant</label>
            <input type="text" name="login" id="login" class="form-control" placeholder="votre identifiant" required>
        </div>

        <div class="mb-3">
            <label for="pwd" class="form-label">Mot de passe</label>
            <input type="password" name="pwd" id="pwd" class="form-control" placeholder="votre mot de passe" required>
        </div>

        <button type="submit" class="btn btn-primary">Se connecter</button>
        <a href="{{ url('/') }}" class="btn btn-secondary">Annuler</a>
    </form>


    @if(isset($erreur))
        <div class="alert alert-danger mt-3">{{ $erreur }}</div>
    @endif

@endsection

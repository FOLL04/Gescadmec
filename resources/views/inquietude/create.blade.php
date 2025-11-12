@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Signaler une inquiétude</h2>

    {{-- Affichage des erreurs --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('inquietude.store') }}" method="POST">
        @csrf

        <label for="etudiant_id">Étudiant</label>
        <select name="etudiant_id" id="etudiant_id" class="form-control" required>
            <option value="">-- Choisir un étudiant --</option>
            @foreach($etudiants as $etudiant)
                <option value="{{ $etudiant->id }}" {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>
                    {{ $etudiant->nom }} {{ $etudiant->prenom }}
                </option>
            @endforeach
        </select>

        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre" value="{{ old('titre') }}" class="form-control" required>

        <label for="message">Message</label>
        <textarea name="message" id="message" class="form-control" required>{{ old('message') }}</textarea>

        <button type="submit" class="btn btn-success">💾 Enregistrer</button>
        <a href="{{ route('inquietude.index') }}" class="btn btn-secondary">⬅ Retour</a>
    </form>
</div>

<style>
.container {
    max-width: 700px;
    margin: 40px auto;
    font-family: Arial, sans-serif;
}
h2 {
    font-size: 22px;
    margin-bottom: 20px;
    color: #2c3e50;
}
label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}
.form-control {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
.btn {
    margin-top: 20px;
    padding: 8px 12px;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
}
.btn-success {
    background: #27ae60;
    color: white;
    border: none;
}
.btn-success:hover {
    background: #219150;
}
.btn-secondary {
    background: #7f8c8d;
    color: white;
    text-decoration: none;
}
.alert-danger {
    background: #f8d7da;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
    color: #721c24;
}
</style>
@endsection

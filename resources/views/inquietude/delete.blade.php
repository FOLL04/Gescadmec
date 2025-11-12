@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Supprimer une Inquiétude</h2>

    <div class="alert alert-warning">
        <strong>Attention :</strong> Vous êtes sur le point de supprimer l’inquiétude <b>{{ $inquietude->titre }}</b> de l’étudiant <b>{{ $inquietude->etudiant->nom }} {{ $inquietude->etudiant->prenom }}</b>.
    </div>

    <form action="{{ route('inquietude.destroy', $inquietude->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">🗑 Confirmer la suppression</button>
        <a href="{{ route('inquietude.index') }}" class="btn btn-secondary">⬅ Annuler</a>
    </form>
</div>

<style>
.container {
    max-width: 700px;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    font-family: 'Segoe UI', Tahoma, sans-serif;
}
h2 {
    font-size: 22px;
    margin-bottom: 20px;
    border-bottom: 2px solid #e74c3c;
    padding-bottom: 8px;
}
.alert-warning {
    background: #fcf8e3;
    color: #8a6d3b;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}
.btn {
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    cursor: pointer;
}
.btn-danger { background: #e74c3c; color: #fff; border: none; }
.btn-danger:hover { background: #c0392b; }
.btn-secondary { background: #7f8c8d; color: #fff; text-decoration: none; }
.btn-secondary:hover { background: #616a6b; }
</style>
@endsection

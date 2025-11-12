@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ isset($cour) ? 'Modifier le cours' : 'Créer un nouveau cours' }}</h2>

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

    <form action="{{ isset($cour) ? route('cour.update', $cour) : route('cour.store') }}" method="POST">
        @csrf
        @if(isset($cour)) @method('PUT') @endif

        <label>Titre</label>
        <input type="text" name="titre" value="{{ old('titre', $cour->titre ?? '') }}" required class="form-control">

        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description', $cour->description ?? '') }}</textarea>

        <label>Durée (heures)</label>
        <input type="number" name="duree_heures" value="{{ old('duree_heures', $cour->duree_heures ?? '') }}" class="form-control">

        <label>Contenu</label>
        <textarea name="contenu" class="form-control">{{ old('contenu', $cour->contenu ?? '') }}</textarea>

        <label>Niveaux</label>
        <div class="checkbox-group">
            @foreach($niveaux as $niveau)
                <label class="checkbox-item">
                    <input type="checkbox" name="niveau_id[]" value="{{ $niveau->id }}"
                        {{ in_array($niveau->id, old('niveau_id', $niveauSelectionnes ?? [])) ? 'checked' : '' }}>
                    {{ $niveau->nom }}
                </label>
            @endforeach
        </div>

        <button type="submit" class="btn btn-success">💾 Enregistrer</button>
        <a href="{{ route('cour.index') }}" class="btn btn-secondary">⬅ Retour</a>
    </form>
</div>

<style>
.container { max-width: 700px; margin: 40px auto; font-family: sans-serif; }
h2 { font-size: 22px; margin-bottom: 20px; }
label { display: block; margin-top: 15px; font-weight: bold; }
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
}
.btn-success { background: #2ecc71; color: white; border: none; }
.btn-secondary { background: #7f8c8d; color: white; text-decoration: none; }
.checkbox-group {
    margin-top: 10px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.checkbox-item {
    background: #f4f4f4;
    padding: 8px 12px;
    border-radius: 5px;
    border: 1px solid #ccc;
    cursor: pointer;
}
.checkbox-item input {
    margin-right: 8px;
}
.alert-danger {
    background: #f8d7da;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
}
</style>
@endsection

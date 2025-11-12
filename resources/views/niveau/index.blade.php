@extends('layouts.app')

@section('content')
<div class="niveau-container">
    <h1 class="niveau-title">Gestion des Niveaux de Cours</h1>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Bouton d'ajout --}}
    <div class="niveau-actions">
        <a href="{{ route('niveaux.create') }}" class="btn btn-add">
            <i class="fas fa-plus-circle"></i> Ajouter un Niveau
        </a>
    </div>

    {{-- Tableau des niveaux --}}
    @if ($niveaux->isEmpty())
        <div class="niveau-empty">
            <p><i class="fas fa-info-circle"></i> Aucun niveau de cours n'a été créé pour l'instant.</p>
        </div>
    @else
        <div class="niveau-table-wrapper">
            <table class="niveau-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Nom du Niveau</th>
                        <th>Durée (Mois)</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($niveaux as $niveau)
                        <tr>
                            <td>{{ $niveau->code }}</td>
                            <td>{{ $niveau->nom }}</td>
                            <td>{{ $niveau->duree_standards_mois ?? 'N/A' }}</td>
                            <td class="text-right">
                               
                                <form action="{{ route('niveaux.destroy', $niveau->id) }}" method="POST" class="inline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce niveau ?')">
                                        <i class="fas fa-trash-alt"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- CSS professionnel --}}
<style>
.niveau-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

.niveau-title {
    font-size: 28px;
    margin-bottom: 30px;
    text-align: center;
    color: #2c3e50;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background-color: #e6ffed;
    border: 1px solid #2ecc71;
    color: #27ae60;
}

.niveau-actions {
    text-align: right;
    margin-bottom: 20px;
}

.btn {
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background-color 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-add {
    background-color: #2980b9;
    color: white;
}

.btn-add:hover {
    background-color: #2471a3;
}

.btn-edit {
    background-color: #f39c12;
    color: white;
    margin-right: 5px;
}

.btn-edit:hover {
    background-color: #e67e22;
}

.btn-delete {
    background-color: #e74c3c;
    color: white;
}

.btn-delete:hover {
    background-color: #c0392b;
}

.niveau-empty {
    background-color: #f9f9f9;
    padding: 40px;
    border-radius: 8px;
    text-align: center;
    font-size: 18px;
    color: #777;
}

.niveau-table-wrapper {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    overflow-x: auto;
}

.niveau-table {
    width: 100%;
    border-collapse: collapse;
}

.niveau-table th,
.niveau-table td {
    padding: 12px 16px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.niveau-table th {
    background-color: #f0f0f0;
    font-size: 14px;
    text-transform: uppercase;
    color: #555;
}

.text-right {
    text-align: right;
}

.inline-form {
    display: inline;
}
</style>
@endsection

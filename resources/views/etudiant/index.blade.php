@extends('layouts.app')

@section('content')
<div class="etudiant-container">
    <h1 class="etudiant-title">Liste des Étudiants</h1>

    {{-- Messages de session --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="etudiant-actions">
        <a href="{{ route('etudiants.create') }}" class="btn btn-add">Ajouter un Étudiant</a>
        <a href="{{ route('inscription.create') }}" class="btn btn-inscrire"> Inscrire un Étudiant</a>
    </div>

    @if ($etudiants->isEmpty())
        <div class="etudiant-empty">
            Aucun étudiant n'a été créé pour l'instant.
        </div>
    @else
        <div class="etudiant-table-wrapper">
            <table class="etudiant-table">
                <thead>
                    <tr>
                        <th>Nom & Prénom</th>
                        <th>Niveau Actuel</th>
                        <th>Période</th>
                        <th>Téléphone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($etudiants as $etudiant)
                    <tr>
                        <td>
                            <strong>{{ $etudiant->nom }} {{ $etudiant->prenom }}</strong><br>
                            <small>Né(e) le {{ \Carbon\Carbon::parse($etudiant->date_naissance)->format('d/m/Y') }}</small>
                        </td>
                        <td>
                            @if ($etudiant->latestInscription)
                                <span class="niveau">{{ $etudiant->latestInscription->niveau->nom ?? 'N/A' }}</span>
                            @else
                                <span class="non-inscrit">Non inscrit</span>
                            @endif
                        </td>
                        <td>
                            @if ($etudiant->latestInscription)
                                <div>Du {{ \Carbon\Carbon::parse($etudiant->latestInscription->date_debut)->format('d/m/Y') }}</div>
                                <div>Au {{ \Carbon\Carbon::parse($etudiant->latestInscription->date_fin)->format('d/m/Y') }}</div>
                            @else
                                <span class="periode-vide">--</span>
                            @endif
                        </td>
                        <td>{{ $etudiant->telephone }}</td>
                        <td>
                            <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">🗑 Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $etudiants->links() }}
        </div>
    @endif
</div>

<style>
.etudiant-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.etudiant-title {
    font-size: 28px;
    margin-bottom: 30px;
    text-align: center;
    color: #333;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-weight: bold;
}

.alert-success {
    background-color: #e6ffed;
    border: 1px solid #2ecc71;
    color: #27ae60;
}

.alert-error {
    background-color: #ffe6e6;
    border: 1px solid #e74c3c;
    color: #c0392b;
}

.etudiant-actions {
    display: flex;
    justify-content: flex-start;
    gap: 15px;
    margin-bottom: 25px;
}

.btn {
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    transition: background-color 0.3s ease;
}

.btn-add {
    background-color: #34495e;
    color: white;
}

.btn-add:hover {
    background-color: #2c3e50;
}

.btn-inscrire {
    background-color: #2980b9;
    color: white;
}

.btn-inscrire:hover {
    background-color: #2471a3;
}

.etudiant-empty {
    text-align: center;
    padding: 40px;
    background-color: #f4f4f4;
    border-radius: 8px;
    font-size: 18px;
    color: #777;
}

.etudiant-table-wrapper {
    overflow-x: auto;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.etudiant-table {
    width: 100%;
    border-collapse: collapse;
}

.etudiant-table th,
.etudiant-table td {
    padding: 15px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    vertical-align: top;
}

.etudiant-table th {
    background-color: #f0f0f0;
    font-size: 14px;
    text-transform: uppercase;
    color: #555;
}

.niveau {
    color: #2c3e50;
    font-weight: bold;
}

.non-inscrit {
    color: #e74c3c;
    font-style: italic;
}

.periode-vide {
    color: #999;
}

.btn-delete {
    background-color: transparent;
    color: #e74c3c;
    border: none;
    font-weight: bold;
    cursor: pointer;
}

.btn-delete:hover {
    color: #c0392b;
}

.pagination {
    margin-top: 30px;
    text-align: center;
}
</style>
@endsection

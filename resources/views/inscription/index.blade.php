@extends('layouts.app')

@section('content')
<div class="inscription-container">
    <h2 class="inscription-title">Liste des étudiants inscrits</h2>
    
    <div class="inscription-actions">
        <a href="{{ route('inscription.create') }}" class="btn btn-primary">➕ Nouvelle Inscription</a>
    </div>

    <div class="inscription-card">
        <div class="card-body">
            <table class="inscription-table">
                <thead>
                    <tr>
                     
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Niveau</th>
                        <th>Code Niveau</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inscriptions as $inscription)
                    <tr>
                        
                        <td>{{ $inscription->etudiant->nom }}</td>
                        <td>{{ $inscription->etudiant->prenom }}</td>
                        <td>{{ $inscription->niveau->nom }}</td>
                        <td>{{ $inscription->niveau->code }}</td>
                        <td>
                            <a href="{{ route('inscription.edit', $inscription->id) }}" class="btn btn-warning">✏️ Modifier</a>
                            
                            <form action="{{ route('inscription.destroy', $inscription->id) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant?')">
                                    🗑 Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.inscription-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.inscription-title {
    font-size: 26px;
    margin-bottom: 25px;
    text-align: center;
    color: #333;
}

.inscription-actions {
    margin-bottom: 20px;
    text-align: left;
}

.btn {
    padding: 8px 14px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    transition: background-color 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background-color: #2c3e50;
    color: white;
}

.btn-primary:hover {
    background-color: #34495e;
}

.btn-warning {
    background-color: #f39c12;
    color: white;
    margin-right: 5px;
}

.btn-warning:hover {
    background-color: #e67e22;
}

.btn-danger {
    background-color: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background-color: #c0392b;
}

.inscription-card {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    padding: 20px;
}

.inscription-table {
    width: 100%;
    border-collapse: collapse;
}

.inscription-table th,
.inscription-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.inscription-table th {
    background-color: #f0f0f0;
    font-size: 14px;
    text-transform: uppercase;
    color: #555;
}

.inline-form {
    display: inline;
}
</style>
@endsection

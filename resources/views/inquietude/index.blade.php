@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des inquiétudes</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
        <h3 style="margin:0; font-size:18px;">Inquiétudes</h3>
        <a href="{{ route('inquietude.create') }}" class="btn" style="background:blue; color:white; padding:8px 12px; border:none; border-radius:5px;">
             Enregistrer une inquiétude
        </a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Titre</th>
                <th>Message</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inquietudes as $inq)
                <tr>
                    <td>{{ $inq->etudiant->nom }} {{ $inq->etudiant->prenom }}</td>
                    <td>{{ $inq->titre }}</td>
                    <td>{{ $inq->message }}</td>
                    <td>{{ $inq->statut }}</td>
                    <td>{{ $inq->date_signalement }}</td>
                    <td>
                        <form action="{{ route('inquietude.delete', $inq) }}" method="POST" onsubmit="return confirm('Supprimer cette inquiétude ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">🗑 Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Aucune inquiétude enregistrée.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.container {
    max-width: 900px;
    margin: 40px auto;
    font-family: Arial, sans-serif;
}
h2 {
    font-size: 22px;
    margin-bottom: 20px;
    color: #2c3e50;
}
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.table th, .table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}
.table th {
    background: #34495e;
    color: white;
}
.table tr:nth-child(even) {
    background: #f9f9f9;
}
.btn {
    padding: 6px 10px;
    border-radius: 5px;
    font-size: 13px;
    cursor: pointer;
}
.btn-danger {
    background: #e74c3c;
    color: white;
    border: none;
}
.btn-danger:hover {
    background: #c0392b;
}
.alert-success {
    background: #d4edda;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
    color: #155724;
}
</style>
@endsection

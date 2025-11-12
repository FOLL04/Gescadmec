@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des cours</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('cour.create') }}" class="btn btn-primary">➕ Nouveau cours</a>

    <table class="table">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Niveaux</th>
                <th>Durée</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cours as $cour)
                <tr>
                    <td>{{ $cour->titre }}</td>
                    <td>
                        @if($cour->niveaux->isNotEmpty())
                            @foreach($cour->niveaux as $niveau)
                                <span class="badge badge-info">{{ $niveau->nom }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">Aucun niveau associé</span>
                        @endif
                    </td>
                    <td>{{ $cour->duree_heures }} h</td>
                    <td>
                        <a href="{{ route('cour.edit', $cour) }}" class="btn btn-secondary">✏️ Modifier</a>
                        <form action="{{ route('cour.destroy', $cour) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce cours ?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger">🗑 Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucun cours enregistré</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.container { max-width: 900px; margin: 40px auto; font-family: sans-serif; }
h2 { font-size: 22px; margin-bottom: 20px; }
.table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.table th, .table td { padding: 10px; border: 1px solid #ccc; }
.btn { padding: 8px 12px; border-radius: 5px; font-size: 14px; text-decoration: none; }
.btn-primary { background: #3498db; color: white; }
.btn-secondary { background: #7f8c8d; color: white; }
.btn-danger { background: #e74c3c; color: white; border: none; }
.alert-success { background: #dff0d8; padding: 10px; border-radius: 5px; margin-top: 10px; }
.badge-info { background: #3498db; color: white; padding: 5px 8px; border-radius: 4px; margin-right: 5px; }
.text-muted { color: #7f8c8d; }
</style>
@endsection

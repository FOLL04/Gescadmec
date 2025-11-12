@extends('layouts.app')

@section('content')
<main class="paiement-wrapper">
    <h1 class="paiement-header">💳 Gestion des Paiements</h1>

    @if (session('success'))
        <div class="paiement-alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="paiement-actions-bar">
        <a href="{{ route('paiement.create') }}" class="btn-main">
            <i class="fas fa-plus"></i> Nouveau Paiement
        </a>
    </div>

    <div class="paiement-table-box">
        <table class="paiement-table-pro">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Niveau</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th>Méthode</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($paiements as $paiement)
                    <tr>
                        <td>{{ $paiement->id }}</td>

                        {{-- Nom du client (étudiant) --}}
                        <td>
                            {{ $paiement->inscription->etudiant->nom ?? '—' }}
                            {{ $paiement->inscription->etudiant->prenom ?? '' }}
                        </td>

                        {{-- Niveau --}}
                        <td>{{ $paiement->inscription->niveau->nom_niveau ?? '—' }}</td>

                        {{-- Montant --}}
                        <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>

                        {{-- Date du paiement --}}
                        <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>

                        {{-- Mode de paiement --}}
                        <td>{{ ucfirst($paiement->mode_paiement) }}</td>

                        {{-- Statut (fixé à "Payé" ici) --}}
                        <td><span class="status-badge">Payé</span></td>

                        {{-- Actions --}}
                        <td class="action-cell">
                            <a href="{{ route('paiement.edit', $paiement->id) }}" class="btn-warning" title="Modifier">
                                ✏️
                            </a>
                            <a href="{{ route('paiement.recu', $paiement->id) }}" class="btn-secondary" title="Imprimer">
                                🖨️
                            </a>
                            <form action="{{ route('paiement.destroy', $paiement->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger" onclick="return confirm('Confirmer la suppression ?')" title="Supprimer">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="no-data">Aucun paiement enregistré</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>

<style>
.paiement-wrapper {
    max-width: 1100px;
    margin: 40px auto;
    padding: 25px;
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: #fdfdfd;
    border-radius: 8px;
}
.paiement-header {
    font-size: 26px;
    font-weight: 600;
    margin-bottom: 25px;
    color: #1a2a3a;
    border-left: 5px solid #3498db;
    padding-left: 10px;
}
.paiement-alert {
    background: #eafaf1;
    border-left: 4px solid #27ae60;
    color: #2e7d32;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 14px;
}
.paiement-actions-bar { text-align: right; margin-bottom: 20px; }
.btn-main {
    background: #3498db; color: #fff; padding: 10px 16px; border-radius: 5px;
    text-decoration: none; font-weight: 500; transition: background 0.3s ease;
}
.btn-main:hover { background: #217dbb; }
.paiement-table-box { overflow-x: auto; }
.paiement-table-pro {
    width: 100%; border-collapse: collapse; background: #fff; border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.paiement-table-pro thead { background: #f0f3f6; }
.paiement-table-pro th {
    padding: 14px; text-align: left; font-weight: 600; color: #2c3e50;
    font-size: 14px; border-bottom: 2px solid #ddd;
}
.paiement-table-pro td {
    padding: 12px; font-size: 14px; color: #2c3e50; border-bottom: 1px solid #eee;
    vertical-align: middle;
}
.paiement-table-pro tbody tr:hover { background: #f9fbfc; }
.status-badge {
    background: #27ae60; color: #fff; padding: 5px 10px; border-radius: 12px;
    font-size: 12px; font-weight: 500;
}
.action-cell a, .action-cell button {
    margin-right: 6px; padding: 6px 10px; border-radius: 4px; font-size: 13px;
    cursor: pointer; text-decoration: none; border: none; transition: background 0.2s ease;
}
.btn-warning { background: #f39c12; color: #fff; } .btn-warning:hover { background: #d68910; }
.btn-secondary { background: #7f8c8d; color: #fff; } .btn-secondary:hover { background: #616a6b; }
.btn-danger { background: #e74c3c; color: #fff; } .btn-danger:hover { background: #c0392b; }
.no-data { text-align: center; font-style: italic; color: #7f8c8d; padding: 20px; }
</style>
@endsection

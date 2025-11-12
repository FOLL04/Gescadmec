@extends('layouts.app')

@section('content')
<div class="form-container">
    <h1 class="form-title">Inscrire un Étudiant à un Niveau</h1>

    {{-- Messages d'erreur --}}
    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Erreur de validation !</strong>
            <span>Veuillez corriger les erreurs ci-dessous.</span>
        </div>
    @endif

    <form method="POST" action="{{ route('inscription.store') }}">
        @csrf

        {{-- Étudiant --}}
        <div class="form-group">
            <label for="etudiant_id">Étudiant à inscrire</label>
            <select id="etudiant_id" name="etudiant_id" class="@error('etudiant_id') input-error @enderror" required>
                <option value="">-- Sélectionnez un étudiant --</option>
                @foreach($etudiants as $etudiant)
                    <option value="{{ $etudiant->id }}" {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>
                        {{ $etudiant->nom }} {{ $etudiant->prenom }} (Né le {{ \Carbon\Carbon::parse($etudiant->date_naissance)->format('d/m/Y') }})
                    </option>
                @endforeach
            </select>
            @error('etudiant_id')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        {{-- Niveau --}}
        <div class="form-group">
            <label for="niveau_id">Niveau de Cours</label>
            <select id="niveau_id" name="niveau_id" class="@error('niveau_id') input-error @enderror" required>
                <option value="">-- Sélectionnez un niveau --</option>
                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}" {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom }} ({{ $niveau->code }})
                    </option>
                @endforeach
            </select>
            @error('niveau_id')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>



        {{--statut--}}
        <div class="form-group">
            <label for="statut">Statut de l'Inscription</label>
            <select id="statut" name="statut" class="@error('statut') input-error @enderror" required>
                <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                <option value="payée" {{ old('statut') == 'payée' ? 'selected' : '' }}>Payée</option>
                <option value="annulée" {{ old('statut') == 'annulée' ? 'selected' : '' }}>Annulée</option>
            </select>
            @error('statut')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>


        {{--montant--}}
        <div class="form-group">
            <label for="montant">Montant de l'Inscription (en USD)</label>
            <input type="number" id="montant" name="montant" step="0.01"
                   value="{{ old('montant') }}" class="@error('montant') input-error @enderror" required>
            @error('montant')
                <p class="error-text">{{ $message }}</p> 
            @enderror
        </div>

        {{-- Date de début --}}
        <div class="form-group">
            <label for="date_debut">Date de Début de l'Inscription</label>
            <input type="date" id="date_debut" name="date_debut"
                   value="{{ old('date_debut', now()->format('Y-m-d')) }}"
                   class="@error('date_debut') input-error @enderror" required>
            @error('date_debut')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        {{-- Date de fin calculée --}}
        <div class="form-group">
            <label for="date_fin">Date de Fin (calculée automatiquement)</label>
            <input type="date" id="date_fin" name="date_fin" readonly class="readonly-input">
        </div>

        {{-- Boutons --}}
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Confirmer l'Inscription</button>
            <a href="{{ route('etudiant.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

{{-- Script de calcul automatique --}}
<script>
    const niveaux = @json($niveaux);

    document.getElementById('niveau_id').addEventListener('change', updateDateFin);
    document.getElementById('date_debut').addEventListener('change', updateDateFin);

    function updateDateFin() {
        const niveauId = document.getElementById('niveau_id').value;
        const dateDebut = document.getElementById('date_debut').value;

        const niveau = niveaux.find(n => n.id == niveauId);
        if (!niveau || !dateDebut) return;

        const debut = new Date(dateDebut);
        debut.setMonth(debut.getMonth() + niveau.duree_standard_mois);

        const yyyy = debut.getFullYear();
        const mm = String(debut.getMonth() + 1).padStart(2, '0');
        const dd = String(debut.getDate()).padStart(2, '0');

        document.getElementById('date_fin').value = `${yyyy}-${mm}-${dd}`;
    }
</script>

{{-- CSS classique --}}
<style>
.form-container {
    max-width: 700px;
    margin: 40px auto;
    padding: 30px;
    background: #f9f9f9;
    border-radius: 8px;
    font-family: Arial, sans-serif;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.form-title {
    font-size: 24px;
    margin-bottom: 25px;
    text-align: center;
    color: #333;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-error {
    background-color: #ffe5e5;
    border: 1px solid #cc0000;
    color: #990000;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
    color: #444;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

.input-error {
    border-color: #e74c3c;
    background-color: #fff5f5;
}

.error-text {
    color: #e74c3c;
    font-size: 12px;
    margin-top: 5px;
}

.readonly-input {
    background-color: #eee;
    cursor: not-allowed;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 30px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn-primary {
    background-color: #2c3e50;
    color: white;
}

.btn-primary:hover {
    background-color: #34495e;
}

.btn-secondary {
    background-color: #bdc3c7;
    color: #333;
}

.btn-secondary:hover {
    background-color: #95a5a6;
}
</style>
@endsection

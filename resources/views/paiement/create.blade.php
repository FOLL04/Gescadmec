@extends('layouts.app')

@section('content')
<div class="paiement-form-wrapper">
    <h1 class="paiement-form-title">💳 Enregistrer un Nouveau Paiement</h1>

    @if ($errors->any())
        <div class="paiement-alert paiement-alert-error">
            <strong>Erreur de validation :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="paiement-alert paiement-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('paiement.store') }}" method="POST" class="paiement-form">
        @csrf

        <!-- Inscription -->
        <div class="paiement-field">
            <label for="inscription_id">Inscription concernée</label>
            <select name="inscription_id" id="inscription_id" required>
                <option value="">-- Sélectionnez une inscription --</option>
                @foreach ($inscriptions as $inscription)
                    <option value="{{ $inscription->id }}" {{ old('inscription_id') == $inscription->id ? 'selected' : '' }}>
                        {{ $inscription->etudiant->nom }} {{ $inscription->etudiant->prenom }}
                        — Niveau: {{ $inscription->niveau->nom_niveau ?? '—' }} (Inscr. #{{ $inscription->id }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Niveau -->
        <div class="paiement-field">
            <label for="niveau_id">Niveau concerné</label>
            <select name="niveau_id" id="niveau_id" required>
                <option value="">-- Sélectionnez un niveau --</option>
                @foreach ($niveaux as $niveau)
                    <option value="{{ $niveau->id }}" {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom_niveau }}
                    </option>
                @endforeach
            </select>
            <small class="paiement-help">Choisissez explicitement le niveau pour ce paiement (requis).</small>
        </div>

        <!-- Montant -->
        <div class="paiement-field">
            <label for="montant">Montant (FCFA)</label>
            <input type="number" step="0.01" min="0" name="montant" id="montant" value="{{ old('montant') }}" required>
        </div>

        <!-- Date -->
        <div class="paiement-field">
            <label for="date_paiement">Date du paiement</label>
            <input type="date" name="date_paiement" id="date_paiement" value="{{ old('date_paiement', \Carbon\Carbon::now()->format('Y-m-d')) }}" required>
        </div>

        <!-- Mode de paiement -->
        <div class="paiement-field">
            <label for="mode_paiement">Mode de paiement</label>
            <select name="mode_paiement" id="mode_paiement" required>
                <option value="">-- Choisir un mode --</option>
                <option value="espece"  {{ old('mode_paiement') == 'espece'  ? 'selected' : '' }}>Espèces</option>
                <option value="carte"   {{ old('mode_paiement') == 'carte'   ? 'selected' : '' }}>Carte bancaire</option>
                <option value="cheque"  {{ old('mode_paiement') == 'cheque'  ? 'selected' : '' }}>Chèque</option>
                <option value="virement"{{ old('mode_paiement') == 'virement'? 'selected' : '' }}>Virement</option>
            </select>
        </div>

        <!-- Référence (optionnelle) -->
        <div class="paiement-field">
            <label for="reference">Référence (optionnel)</label>
            <input type="text" name="reference" id="reference" value="{{ old('reference') }}" placeholder="N° reçu ou transaction">
        </div>

        <div class="paiement-actions">
            <button type="submit" class="paiement-btn paiement-btn-primary">Enregistrer le paiement et générer le reçu</button>
            <a href="{{ route('paiement.index') }}" class="paiement-btn paiement-btn-secondary">⬅ Retour à la liste</a>
        </div>
    </form>
</div>

<style>
/* Container */
.paiement-form-wrapper {
    max-width: 820px;
    margin: 40px auto;
    padding: 26px;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(18, 38, 63, 0.08);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

/* Title */
.paiement-form-title {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 22px;
    color: #1b2a41;
    display: inline-block;
    padding-left: 12px;
    border-left: 5px solid #2d9cdb;
}

/* Alerts */
.paiement-alert {
    padding: 12px 14px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
}
.paiement-alert-error {
    background: #fdecea;
    border: 1px solid #f5c2c7;
    color: #b02a37;
}
.paiement-alert-success {
    background: #eaf7ed;
    border: 1px solid #b7e4c7;
    color: #146c43;
}

/* Form fields */
.paiement-form .paiement-field {
    margin-bottom: 1.2rem;
}
.paiement-form label {
    display: block;
    margin-bottom: 0.55rem;
    font-weight: 600;
    color: #2c3e50;
}
.paiement-form input,
.paiement-form select {
    width: 100%;
    padding: 0.7rem 0.8rem;
    border: 1px solid #cfd8dc;
    border-radius: 8px;
    background: #fbfbfb;
    font-size: 14px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    box-sizing: border-box;
}
.paiement-form input:focus,
.paiement-form select:focus {
    border-color: #2d9cdb;
    background: #ffffff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(45, 156, 219, 0.18);
}

/* Help */
.paiement-help {
    display: block;
    margin-top: 6px;
    font-size: 12px;
    color: #607d8b;
}

/* Actions & Buttons */
.paiement-actions {
    display: flex;
    gap: 12px;
    margin-top: 18px;
    flex-wrap: wrap;
}
.paiement-btn {
    display: inline-block;
    padding: 12px 18px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.05s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}
.paiement-btn-primary {
    background-color: #2d9cdb;
    color: #ffffff;
    border: none;
    box-shadow: 0 2px 8px rgba(45, 156, 219, 0.35);
}
.paiement-btn-primary:hover {
    background-color: #1f80b5;
}
.paiement-btn-primary:active {
    transform: translateY(1px);
}
.paiement-btn-secondary {
    background-color: #eceff1;
    color: #37474f;
    border: 1px solid #cfd8dc;
}
.paiement-btn-secondary:hover {
    background-color: #e0e6ea;
}

/* Responsive */
@media (max-width: 640px) {
    .paiement-form-wrapper { padding: 18px; }
    .paiement-actions { flex-direction: column; }
    .paiement-btn { width: 100%; text-align: center; }
}
</style>
@endsection

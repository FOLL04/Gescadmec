<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f6f8;
            color: #2c3e50;
        }

        .recu-container {
            max-width: 780px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        .recu-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .recu-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #34495e;
            margin-bottom: 8px;
        }

        .recu-date {
            font-size: 14px;
            color: #7f8c8d;
        }

        .recu-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .recu-table th, .recu-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        .recu-table th {
            background-color: #ecf0f1;
            text-align: left;
            width: 35%;
            font-weight: 600;
            color: #2c3e50;
        }

        .recu-table td {
            background-color: #ffffff;
        }

        .recu-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-print, .btn-back {
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-print {
            background-color: #3498db;
            color: white;
            border: none;
        }

        .btn-print:hover {
            background-color: #217dbb;
        }

        .btn-back {
            background-color: #95a5a6;
            color: white;
        }

        .btn-back:hover {
            background-color: #7f8c8d;
        }

        @media print {
            .recu-actions {
                display: none !important;
            }

            .recu-container {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="recu-container">
        <div class="recu-header">
            <h1>Reçu de Paiement</h1>
            <p class="recu-date">Émis le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</p>
        </div>

        <table class="recu-table">
            <tr>
                <th>Étudiant</th>
                <td>
                    {{ $paiement->inscription->etudiant->nom ?? '—' }}
                    {{ $paiement->inscription->etudiant->prenom ?? '' }}
                </td>
            </tr>
            <tr>
                <th>Niveau</th>
                <td>{{ $paiement->inscription->niveau->nom_niveau ?? '—' }}</td>
            </tr>
            <tr>
                <th>Montant</th>
                <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <th>Date du Paiement</th>
                <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Mode de Paiement</th>
                <td>{{ ucfirst($paiement->mode_paiement) }}</td>
            </tr>
            @if ($paiement->reference)
            <tr>
                <th>Référence</th>
                <td>{{ $paiement->reference }}</td>
            </tr>
            @endif
        </table>

        <div class="recu-actions">
            <button onclick="window.print()" class="btn-print">🖨️ Imprimer</button>
            <a href="{{ route('paiement.index') }}" class="btn-back">⬅ Retour</a>
        </div>
    </div>
</body>
</html>

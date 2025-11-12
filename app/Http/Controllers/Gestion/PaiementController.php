<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Modèles utilisés
use App\Models\Paiement;
use App\Models\Inscription;
use App\Models\Niveau;

class PaiementController extends Controller
{
    /**
     * Affiche la liste des paiements avec les inscriptions et étudiants associés.
     */
    public function index()
    {
      $paiements = Paiement::with('inscription.etudiant', 'inscription.niveau')->get();

         return view('paiement.index', compact('paiements'));
    }

    /**
     * Affiche le formulaire de création d'un paiement.
     */
    public function create()
    {
        $inscriptions = Inscription::with('etudiant')->get()->sortBy(function ($i) {
            return $i->etudiant->nom ?? '';
        });

        $niveaux = Niveau::all();
        return view('paiement.create', compact('inscriptions', 'niveaux'));
    }

    /**
     * Enregistre un nouveau paiement lié à une inscription.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_paiement'   => ['required', 'date'],
            'montant'         => ['required', 'numeric', 'min:0'],
            'mode_paiement'   => ['required', 'in:espece,carte,cheque,virement'],
            'inscription_id'  => ['required', 'exists:inscriptions,id'],
            'niveau_id'       => ['required', 'exists:niveaux,id'], // ← rendre obligatoire si la BDD l'exige
            'reference'       => ['nullable', 'string', 'max:100'],
        ]);

        $paiement = Paiement::create($validated);

        return redirect()
            ->route('paiement.recu', $paiement->id)
            ->with('success', 'Paiement enregistré avec succès. Reçu généré.');
    }

    /**
     * Affiche le reçu pour impression.
     */
    public function recu(Paiement $paiement)
    {
        $paiement->load('inscription.etudiant', 'inscription.niveau');
        return view('paiement.recu', compact('paiement'));
    }

    /**
     * Supprime un paiement.
     */
    public function destroy(Paiement $paiement)
    {
        try {
            $paiement->delete();
            return redirect()->route('paiement.index')->with('success', 'Paiement supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la suppression du paiement.');
        }
    }
}

<?php
namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Inquietude;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InquietudeController extends Controller
{
    /**
     * Affiche la liste des inquiétudes avec l'étudiant associé.
     */
    public function index()
    {
        $inquietudes = Inquietude::with('etudiant')->latest()->get();
        return view('inquietude.index', compact('inquietudes'));
    }

    /**
     * Affiche le formulaire de création d'une inquiétude.
     */
    public function create()
    {
        $etudiants = Etudiant::orderBy('nom')->get();
        return view('inquietude.create', compact('etudiants'));
    }

    /**
     * Enregistre une nouvelle inquiétude.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'etudiant_id' => ['required', 'exists:etudiants,id'],
            'titre'       => ['required', 'string', 'max:255'],
            'message'     => ['required', 'string'],
        ]);

        // Ajout automatique du statut et de la date
        $validated['date_signalement'] = Carbon::now();
        $validated['statut'] = 'non traité';

        Inquietude::create($validated);

        return redirect()
            ->route('inquietude.index')
            ->with('success', 'Inquiétude signalée avec succès.');
    }

    /**
     * Supprime une inquiétude.
     */
    public function destroy(Inquietude $inquietude)
    {
        $inquietude->delete();

        return redirect()
            ->route('inquietude.index')
            ->with('success', 'Inquiétude supprimée.');
    }

    /**
     * Affiche une inquiétude en détail.
     */
    public function show(Inquietude $inquietude)
    {
        return view('inquietude.index', compact('inquietude'));
    }

    /**
     * Affiche le formulaire d'édition.
     */
    public function edit(Inquietude $inquietude)
    {
        //
    }

    /**
     * Met à jour une inquiétude.
     */
    public function update(Request $request, Inquietude $inquietude)
    {
       //
    }
}

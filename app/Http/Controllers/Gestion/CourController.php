<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Cour;
use App\Models\Niveau;
use Illuminate\Http\Request;

class CourController extends Controller
{
    /**
     * Affiche la liste des cours avec leurs niveaux.
     */
    public function index()
    {
        $cours = Cour::with('niveaux')->orderBy('titre')->get();
        return view('cour.index', compact('cours'));
    }

    /**
     * Affiche le formulaire de création d’un cours.
     */
    public function create()
    {
        $niveaux = Niveau::orderBy('nom')->get();
        return view('cour.create', compact('niveaux'));
    }

    /**
     * Enregistre un nouveau cours et ses niveaux associés.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255|unique:cours,titre',
            'description' => 'nullable|string',
            'duree_heures' => 'nullable|integer|min:1',
            'contenu' => 'nullable|string',
            'niveau_id' => 'required|array',
            'niveau_id.*' => 'exists:niveaux,id',
        ]);

        // Création du cours
        $cour = Cour::create([
            'titre' => $validated['titre'],
            'description' => $validated['description'] ?? null,
            'duree_heures' => $validated['duree_heures'] ?? null,
            'contenu' => $validated['contenu'] ?? null,
        ]);

        // Association des niveaux via la table pivot
        $cour->niveaux()->attach($validated['niveau_id']);

        return redirect()->route('cour.index')->with('success', 'Cours créé avec succès.');
    }

    /**
     * Affiche le formulaire de modification d’un cours.
     */
    public function edit(Cour $cour)
    {
        $cour->load('niveaux');
        $niveaux = Niveau::orderBy('nom')->get();
        $niveauSelectionnes = $cour->niveaux->pluck('id')->toArray();

        return view('cour.edit', compact('cour', 'niveaux', 'niveauSelectionnes'));
    }

    /**
     * Met à jour un cours et ses niveaux associés.
     */
    public function update(Request $request, Cour $cour)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255|unique:cours,titre,' . $cour->id,
            'description' => 'nullable|string',
            'duree_heures' => 'nullable|integer|min:1',
            'contenu' => 'nullable|string',
            'niveau_id' => 'required|array',
            'niveau_id.*' => 'exists:niveaux,id',
        ]);

        // Mise à jour du cours
        $cour->update([
            'titre' => $validated['titre'],
            'description' => $validated['description'] ?? null,
            'duree_heures' => $validated['duree_heures'] ?? null,
            'contenu' => $validated['contenu'] ?? null,
        ]);

        // Synchronisation des niveaux
        $cour->niveaux()->sync($validated['niveau_id']);

        return redirect()->route('cour.index')->with('success', 'Cours mis à jour avec succès.');
    }

    /**
     * Supprime un cours et détache ses niveaux.
     */
    public function destroy(Cour $cour)
    {
        $cour->niveaux()->detach();
        $cour->delete();

        return redirect()->route('cour.index')->with('success', 'Cours supprimé.');
    }
}

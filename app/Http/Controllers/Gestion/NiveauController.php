<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Niveau;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class NiveauController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Récupère tous les niveaux et les trie par nom pour un affichage plus clair.
        $niveaux = Niveau::orderBy('nom', 'asc')->get();
        
        // 2. Affiche la vue avec la liste des niveaux
        // NOTE: Le chemin de la vue doit correspondre à votre structure de dossiers
        return view('niveau.index', compact('niveaux'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retourne la vue pour afficher le formulaire de création d'un niveau
        // NOTE: Chemin aligné sur 'gestion.niveaux.create'
        return view('niveau.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation des données
        $validatedData = $request->validate([
            // Assurez-vous que ces champs correspondent à votre modèle/migration
            'code' => 'required|string|max:10|unique:niveaux,code', // Unique dans la table 'niveaux'
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duree_standards_mois' => 'nullable|integer|min:1',
        ]);

        try {
            // 2. Création de l'enregistrement
            Niveau::create($validatedData);

            // 3. Redirection avec un message de succès
            return redirect()->route('niveau.index')
                             ->with('success', 'Le niveau "' . $request->nom . '" a été créé avec succès.');
                             
        } catch (\Exception $e) {
            // En cas d'erreur de base de données (rare si la validation passe)
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Erreur lors de la création du niveau.'); 
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Niveau $niveau)
    {
        // Logique pour afficher un niveau spécifique
        return view('niveau.index', compact('niveau'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Niveau $niveau)
    {
        // //POUR afficher le formulaire d'édition d'un niveau
        // return view('niveau.edit', compact('niveau'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Niveau $niveau)
    {
        //pour mettre à jour un niveau existant
        // 1. Validation des données
        $validatedData = $request->validate([
            'code' => 'required|string|max:10|unique:niveaux,code,' . $niveau->id, // Unique sauf pour l'enregistrement actuel
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duree_standards_mois' => 'nullable|integer|min:1',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Niveau $niveau)
    {
        //pour supprimer un niveau
        try {
            $niveau->delete();
            return redirect()->route('niveaux.index')
                             ->with('success', 'Le niveau a été supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Erreur lors de la suppression du niveau.');
        }
    }
}
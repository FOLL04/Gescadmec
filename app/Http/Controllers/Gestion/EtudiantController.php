<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     * Inclut l'inscription la plus récente et le niveau associé pour l'affichage.
     */
    public function index()
    {
        // Utilise la relation 'latestInscription' définie dans le modèle Etudiant, 
        // et charge le 'niveau' via cette inscription.
        $etudiants = Etudiant::with('latestInscription.niveau')
                             ->orderBy('nom', 'asc')
                             ->paginate(10); // Utilisation de paginate pour une meilleure performance
        
        return view('etudiant.index', compact('etudiants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('etudiant.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation des données
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            // 'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:20|unique:etudiants,telephone', // Assurez-vous que le téléphone est unique
            'email' => 'nullable|email|unique:etudiants,email',
            
            // Champs du contact d'urgence, maintenant requis
            'nom_contact_urgence' => 'nullable|string|max:255',
            'telephone_contact_urgence' => 'nullable|string|max:20',
        ]);
        
        try {
            // 2. Création de l'étudiant
            Etudiant::create($validatedData);

            // 3. Redirection avec message de succès
            return redirect()->route('etudiant.index')
                             ->with('success', 'L\'étudiant ' . $request->prenom . ' ' . $request->nom . ' a été créé avec succès.');
                             
        } catch (\Exception $e) {
            // En cas d'erreur de base de données (ex: téléphone/email non unique)
            \Log::error('Erreur création étudiant: ' . $e->getMessage()); 
            
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Erreur lors de la création de l\'étudiant. Vérifiez les données uniques.'); 
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Etudiant $etudiant)
    {
        try {
            $nomComplet = $etudiant->prenom . ' ' . $etudiant->nom;
            
            // La suppression en cascade des inscriptions est recommandée si la migration est configurée
            $etudiant->delete();

            return redirect()->route('etudiant.index')
                             ->with('success', 'L\'étudiant ' . $nomComplet . ' a été supprimé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Impossible de supprimer l\'étudiant. Il peut y avoir des contraintes de clé étrangère.');
        }
    }

    // Les autres méthodes (show, edit, update) sont omises pour l'instant
}
<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Niveau;
use Carbon\Carbon;

class InscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //AFFICHER LA LISTE DES INSCRIPTIONS
       $inscriptions = Inscription::with('etudiant')->get();
       $inscriptions = Inscription::with(['etudiant', 'niveau'])->get();
         return view('inscription.index', compact('inscriptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //récupère tout les etudiants creer par nom
        $etudiants = Etudiant::orderBy('nom')->get();


        //récupère tout les niveaux creer par nom
        $niveaux = Niveau::orderBy('nom')->get();
        return view('inscription.create', compact('etudiants', 'niveaux'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{

    // dd($request->all());

    $validatedData = $request->validate([
        'date_debut' => ['required', 'date'],
        'montant' => ['required', 'numeric', 'min:0'],
        'statut' => ['required', 'in:en_cours,payée,annulée'],
        'etudiant_id' => ['required', 'exists:etudiants,id'],
        'niveau_id' => ['required', 'exists:niveaux,id'],
    ]);

    // Calcul dynamique de la date de fin
    $niveau = Niveau::findOrFail($validatedData['niveau_id']);
    $dateDebut = Carbon::parse($validatedData['date_debut']);
    $dateFin = $dateDebut->copy()->addMonths($niveau->duree_standard_mois);
    $validatedData['date_fin'] = $dateFin->toDateString();

    // Enregistrement
    Inscription::create($validatedData);

    return redirect()->route('inscription.index')
        ->with('success', 'L\'inscription a été enregistrée avec succès.');
}

    /**
     * Display the specified resource.
     */
    public function show(Inscription $inscription)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inscription $inscription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inscription $inscription)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inscription $inscription)
    {
        //pour supprimer une inscription
        $inscription->delete(); 
        return redirect()->route('inscription.index')
            ->with('success', 'L\'inscription a été supprimée avec succès.');
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Gestion\EtudiantController;
use App\Http\Controllers\Gestion\NiveauController;
use App\Http\Controllers\Gestion\CourController;
use App\Http\Controllers\Gestion\InscriptionController;
use App\Http\Controllers\Gestion\PaiementController;
use App\Http\Controllers\Gestion\InquietudeController;


// --- 1. ROUTES PUBLIQUES (NON CONNECTÉES) ---

// Route racine : redirige vers la page de connexion
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Routes de connexion (accessibles uniquement si non connecté)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// --- 2. ROUTES SÉCURISÉES (CONNECTÉES) ---

Route::middleware('auth')->group(function () {

    // Dashboard principal après connexion
    Route::get('/dashboard', function () {
        return view('gestion.dashboard');
    })->name('dashboard');

    // Déconnexion
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');



    // Routes de gestion des ressources ETUDIANTS et NIVEAUX
    Route::resource('etudiants', EtudiantController::class);
    //route pour afficher la liste des étudiants après l'ajout d'un étudiant
    Route::get('etudiants', [EtudiantController::class, 'index'])->name('etudiant.index');

     // route pour gestions des niveaux
    Route::resource('niveaux', NiveauController::class);

    // route pour gestions des cours
    Route::resource('cours', CourController::class);
    Route::get('cours/niveau/{niveau}', [CourController::class, 'getByNiveau'])->name('cours.byNiveau');
    Route::get('cours', [CourController::class, 'index'])->name('cour.index');
    Route::get('cours/create', [CourController::class, 'create'])->name('cour.create');
    Route::post('cours', [CourController::class, 'store'])->name('cour.store');
    Route::get('cours/{cour}/edit', [CourController::class, 'edit'])->name('cour.edit');
    Route::get('cours/{cour}', [CourController::class, 'destroy'])->name('cour.destroy');
    Route::put('cours/{cour}', [CourController::class, 'update'])->name('cour.update');




    //pour les inscriptions
    Route::resource('inscriptions', InscriptionController::class);
    Route::get('inscriptions', [InscriptionController::class, 'index'])->name('inscription.index');
    Route::get('inscriptions/create', [InscriptionController::class, 'create'])->name('inscription.create');
    Route::post('inscriptions', [InscriptionController::class, 'store'])->name('inscription.store');
    Route::get('inscriptions/{inscription}/edit', [InscriptionController::class, 'edit'])->name('inscription.edit');
    Route::get('inscriptions/{inscription}', [InscriptionController::class, 'destroy'])->name('inscription.destroy');
    Route::put('inscriptions/{inscription}', [InscriptionController::class, 'update'])->name('inscription.update');



    //route pour paiements
    Route::resource('paiements', PaiementController::class); // ← Ajouté si manquant
    Route::get('paiements', [PaiementController::class, 'index'])->name('paiement.index');
    Route::get('paiements/create', [PaiementController::class, 'create'])->name('paiement.create');
    Route::post('paiements', [PaiementController::class, 'store'])->name('paiement.store');
    Route::get('paiements/{paiement}/edit', [PaiementController::class, 'edit'])->name('paiement.edit');
    Route::get('paiements/{paiement}', [PaiementController::class, 'destroy'])->name('paiement.destroy');
    Route::put('paiements/{paiement}', [PaiementController::class, 'update'])->name('paiement.update');
    Route::get('paiements/{paiement}/recu', [PaiementController::class, 'recu'])->name('paiement.recu'); 



    //route pour les inquietudes
    Route::resource('inquietudes', InquietudeController::class); // ← Ajouté si manquant
    Route::get('inquietudes', [InquietudeController::class, 'index'])->name('inquietude.index');
    Route::get('inquietudes/create', [InquietudeController::class, 'create'])->name('inquietude.create');
    Route::post('inquietudes', [InquietudeController::class, 'store'])->name('inquietude.store');
    Route::get('inquietudes/{inquietude}', [InquietudeController::class, 'destroy'])->name('inquietude.delete');
});

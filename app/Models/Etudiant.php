<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    //les champs que je dois recupérer

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'date_de_naissance',
        'nom_contact_urgence',
        'telephone_contact_urgente',
        'motivation'
    ];


    // les relations avec les autres modeles
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'etudiant_id'); // clé étrangère dans la table inscriptions
    }
    public function inquietudes()
    {
        return $this->hasMany(Inquietude::class, 'etudiant_id'); // clé étrangère dans la table inquietudes
    }
    public function niveaux()
    {
        return $this->belongsToMany(Niveau::class, 'inscriptions', 'etudiant_id', 'niveau_id'); // clé étrangère dans la table inscriptions (table pivot qui relie etudiants et niveaux)
    }

    public function latestInscription()
    {
        return $this->hasOne(Inscription::class, 'etudiant_id')->latestOfMany();
    }
}

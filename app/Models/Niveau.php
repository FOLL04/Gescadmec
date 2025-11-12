<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    protected $fillable = [
        'code',
        'nom',
        'description',
        'duree_standars_mois'
    ];

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'niveaux_id');
    }  
    
    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class, 'inscriptions', 'niveaux_id', 'etudiants_id');
    }

    public function cours()
    {
        return $this->belongsToMany(Cour::class, 'cour_niveau', 'niveau_id', 'cour_id');
    }
}

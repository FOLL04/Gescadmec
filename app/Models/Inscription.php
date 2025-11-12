<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    // les champs à récupérer
    protected $fillable = [
        'date_debut',
        'date_fin',
        'montant',
        'statut',
        'etudiant_id',
        'niveau_id'
    ];

   public function etudiant()
{
    return $this->belongsTo(Etudiant::class);
}

public function niveau()
{
    return $this->belongsTo(Niveau::class);
}

}

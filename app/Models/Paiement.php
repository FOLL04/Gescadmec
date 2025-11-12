<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    // les champs à récupérer
   protected $fillable = [
    'montant',
    'date_paiement',
    'mode_paiement',
    'reference',
    'inscription_id',
    'niveau_id',
];


    // les relations avec les autres modeles
    public function inscription()
{
    return $this->belongsTo(Inscription::class);
}

public function niveau()
{
    return $this->belongsTo(Niveau::class); // si niveau_id est dans paiements
}

public function etudiant()
{
    return $this->inscription ? $this->inscription->etudiant : null;
}

   


}

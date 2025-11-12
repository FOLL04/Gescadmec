<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquietude extends Model
{
    protected $fillable = [
        'etudiant_id',
        'titre',
        'message',
        'statut',
        'date_signalement',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id'); //clé etrangere de la table etudiants
    }
}

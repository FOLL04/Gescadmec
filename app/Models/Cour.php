<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cour extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'duree_heures',
        'contenu',
    ];

    /**
     * Relation many-to-many avec Niveau via la table cour_niveau
     */
    public function niveaux(): BelongsToMany
    {
        return $this->belongsToMany(Niveau::class, 'cour_niveau', 'cour_id', 'niveau_id');
    }
}

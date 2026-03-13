<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    protected $fillable = [
        'titre',
        'auteur',
        'isbn',
        'description',
        'annee_publication',
        'editeur',
        'genre',
    ];

    public function exemplaires()
    {
        return $this->hasMany(Exemplaire::class);
    }
}

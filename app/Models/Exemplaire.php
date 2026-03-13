<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exemplaire extends Model
{
    protected $fillable = [
        'livre_id',
        'code_barre',
        'etat',
        'localisation',
        'date_acquisition',
        'notes',
    ];

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }
}

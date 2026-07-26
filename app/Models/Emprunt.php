<?php

namespace App\Models;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $fillable = [
        'livre_id',
        'nom_personne',
        'date_emprunt',
        'date_retour',
        'retourne',
    ];

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }
}

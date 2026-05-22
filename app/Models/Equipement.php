<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{
    protected $fillable = [
    'modele_id','numero_serie','zone_id','etagere_id',
    'niveau_hauteur','statut','qr_code_path','entered_at'
];

public function modele()
{
     return $this->belongsTo(Modele::class);
 }

public function zone()
    {
     return $this->belongsTo(Zone::class);
}

public function etagere()
 {
    return $this->belongsTo(Etagere::class);
}

public function diagnostics()
{
    return $this->hasMany(Diagnostic::class);
 }

public function composants()
{
    return $this->hasMany(Composant::class, 'equipement_source_id');
}

public function mouvements()
{
    return $this->hasMany(Mouvement::class);
}
protected $casts = [
    'entered_at' => 'datetime',
];
}

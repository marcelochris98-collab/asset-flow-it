<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Composant extends Model
{
    protected $fillable = [
    'equipement_source_id','type_composant','format',
    'etat','zone_id','etagere_id','niveau_hauteur','statut'
];

public function source()  { return $this->belongsTo(Equipement::class, 'equipement_source_id'); }
public function zone()    { return $this->belongsTo(Zone::class); }
public function etagere() { return $this->belongsTo(Etagere::class); }
}

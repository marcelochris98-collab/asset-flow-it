<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etagere extends Model
{
   protected $fillable = ['zone_id','libelle','nb_niveaux'];
public function zone()       { return $this->belongsTo(Zone::class); }
public function equipements(){ return $this->hasMany(Equipement::class); }
}
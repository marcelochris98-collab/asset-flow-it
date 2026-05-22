<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
   protected $fillable = ['libelle','couleur_hex','description'];
public function etageres()   { return $this->hasMany(Etagere::class); }
public function equipements(){ return $this->hasMany(Equipement::class); }
}
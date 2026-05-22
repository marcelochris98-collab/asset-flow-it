<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modele extends Model
{
 protected $fillable = ['marque_id','categorie_id','designation','specs_json'];
protected $casts = ['specs_json' => 'array'];
public function marque()      { return $this->belongsTo(Marque::class); }
public function categorie()   { return $this->belongsTo(Categorie::class); }
public function connecteurs() { return $this->hasMany(ConnecteurModele::class); }
public function equipements() { return $this->hasMany(Equipement::class); }
}
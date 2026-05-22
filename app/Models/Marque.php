<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marque extends Model
{
   protected $fillable = ['nom','logo_url'];
public function modeles() { return $this->hasMany(Modele::class); }
}
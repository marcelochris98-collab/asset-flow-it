<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Greffe extends Model
{
    protected $fillable = ['composant_id','equipement_receveur_id','technicien_id','notes','greffed_at'];

public function composant()
 {
     return $this->belongsTo(Composant::class);
}


public function receveur()
 {
    return $this->belongsTo(Equipement::class, 'equipement_receveur_id');
    }


public function technicien()
 {
    return $this->belongsTo(\App\Models\User::class, 'technicien_id');
 }

protected $casts = ['greffed_at' => 'datetime'];
}
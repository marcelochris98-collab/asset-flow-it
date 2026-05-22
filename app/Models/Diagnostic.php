<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostic extends Model
{protected $fillable = ['equipement_id','technicien_id','niveau_defaillance','observations','diagnosed_at'];

public function equipement()
 {
    return $this->belongsTo(Equipement::class);
}
public function technicien()
{
     return $this->belongsTo(\App\Models\User::class, 'technicien_id');
     }
     protected $casts = [
    'diagnosed_at' => 'datetime',
];
}

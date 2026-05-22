<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
   protected $fillable = [
    'user_id','role','action','entite','entite_id',
    'data_avant','data_apres','ip','user_agent'
];
protected $casts = ['data_avant' => 'array', 'data_apres' => 'array'];

public const UPDATED_AT = null; // append-only

public function user()
 {
     return $this->belongsTo(User::class);
 }
}

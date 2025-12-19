<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voto extends Model
{
    protected $fillable = ['user_id', 'votacion_id', 'opcion_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function votacion()
    {
        return $this->belongsTo(Votacion::class);
    }

    public function opcion()
    {
        return $this->belongsTo(Opcion::class);
    }
}

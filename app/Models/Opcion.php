<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opcion extends Model
{
    protected $table = 'opciones';
    protected $fillable = ['votacion_id', 'nombre', 'descripcion'];

    public function votacion()
    {
        return $this->belongsTo(Votacion::class);
    }

    public function votos()
    {
        return $this->hasMany(Voto::class);
    }

    public function totalVotos()
    {
        return $this->votos()->count();
    }
}

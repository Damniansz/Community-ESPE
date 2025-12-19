<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Votacion extends Model
{
    protected $table = 'votaciones';
    protected $fillable = ['titulo', 'descripcion', 'estado', 'fecha_inicio', 'fecha_fin', 'created_by'];
    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function opciones()
    {
        return $this->hasMany(Opcion::class);
    }

    public function votos()
    {
        return $this->hasMany(Voto::class);
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function estaActiva()
    {
        $ahora = now();
        return $this->estado === 'activa' && 
               $ahora->greaterThanOrEqualTo($this->fecha_inicio) &&
               $ahora->lessThanOrEqualTo($this->fecha_fin);
    }
    
    /**
     * Actualiza el estado de la votación basado en las fechas
     */
    public function actualizarEstado()
    {
        $ahora = now();
        
        if ($ahora->lessThan($this->fecha_inicio)) {
            $this->estado = 'inactiva';
        } elseif ($ahora->greaterThan($this->fecha_fin)) {
            $this->estado = 'completada';
        } else {
            $this->estado = 'activa';
        }
        
        $this->save();
    }
}
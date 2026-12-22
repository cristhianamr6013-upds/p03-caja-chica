<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $fillable = [
        'nombre',
        'monto_inicial',
        'monto_minimo',
        'estado',
        'fecha_apertura',
        'fecha_cierre',
        'user_id',
    ];

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function arqueos()
    {
        return $this->hasMany(Arqueo::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
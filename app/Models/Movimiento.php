<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $fillable = [
        'caja_id',
        'categoria_id',
        'tipo',
        'monto',
        'concepto',
        'comprobante',
        'fecha',
        'user_id',
    ];

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
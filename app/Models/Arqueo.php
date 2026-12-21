<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arqueo extends Model
{
    protected $fillable = [
        'caja_id',
        'saldo_sistema',
        'saldo_fisico',
        'diferencia',
        'observaciones',
        'fecha_arqueo',
        'user_id',
    ];

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
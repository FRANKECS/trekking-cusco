<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alquiler extends Model
{
    use HasFactory;

    protected $table = 'alquileres';

    protected $fillable = [
        'cliente_id', 'personal_almacen_id', 'fecha_salida',
        'fecha_retorno', 'equipo_detalle', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_salida'  => 'datetime',
            'fecha_retorno' => 'datetime',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function personalAlmacen(): BelongsTo
    {
        return $this->belongsTo(PersonalAlmacen::class);
    }

    public function devolucion(): HasOne
    {
        return $this->hasOne(Devolucion::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'documento', 'nombres', 'apellidos', 'fecha_nacimiento',
        'nacionalidad', 'telefono', 'correo',
    ];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function alquileres(): HasMany
    {
        return $this->hasMany(Alquiler::class);
    }

    // Historial de devoluciones del cliente a través de sus alquileres
    public function devoluciones(): HasManyThrough
    {
        return $this->hasManyThrough(Devolucion::class, Alquiler::class);
    }
}
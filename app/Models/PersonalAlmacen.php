<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalAlmacen extends Model
{
    use HasFactory;

    protected $table = 'personal_almacen';

    public const TURNOS = [
        'Mañana (06:00 - 14:00)',
        'Tarde (14:00 - 22:00)',
        'Completo (08:00 - 17:00)',
    ];

    protected $fillable = [
        'user_id',
        'dni',
        'codigo_empleado',
        'nombres',
        'apellidos',
        'turno',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alquileres(): HasMany
    {
        return $this->hasMany(Alquiler::class, 'personal_almacen_id');
    }

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->where('activo', true);
    }

    public function scopeDeTurno(Builder $consulta, ?string $turno): void
    {
        if ($turno) {
            $consulta->where('turno', $turno);
        }
    }
}
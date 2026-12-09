<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Alquiler extends Model
{
    use HasFactory;

    protected $table = 'alquileres';

    public const DURACION_MINUTOS = 30; // RN02
    public const INICIO_JORNADA   = '08:00';
    public const FIN_JORNADA      = '12:00';

    public const ESTADOS = ['pendiente', 'confirmado', 'devuelto', 'cancelado'];
    public const ACTIVOS = ['pendiente', 'confirmado'];

    // De qué estado a cuáles se puede pasar (RF12, RN05, RN06)
    public const TRANSICIONES = [
        'pendiente'  => ['confirmado', 'cancelado'],
        'confirmado' => ['cancelado'],
        'devuelto'   => [],
        'cancelado'  => [],
    ];

    public const ACCIONES = [
        'confirmado' => 'Confirmar entrega',
        'cancelado'  => 'Cancelar alquiler',
    ];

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

    public static function turnos(): array
    {
        $turnos = [];
        $hora = Carbon::createFromTimeString(self::INICIO_JORNADA);
        $fin  = Carbon::createFromTimeString(self::FIN_JORNADA);

        while ($hora->lt($fin)) {
            $turnos[] = $hora->format('H:i');
            $hora->addMinutes(self::DURACION_MINUTOS);
        }

        return $turnos;
    }

    public function esEditable(): bool // RN06
    {
        return in_array($this->estado, self::ACTIVOS, true);
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->whereIn('estado', self::ACTIVOS);
    }

    public function scopeDelDia(Builder $consulta, CarbonInterface $dia): void
    {
        $consulta->whereBetween('fecha_salida', [
            $dia->copy()->startOfDay(),
            $dia->copy()->endOfDay(),
        ]);
    }

    // Alquileres que ocupan el intervalo [$inicio, $fin) (RN02)
    public function scopeQueSeCruzan(Builder $consulta, $inicio, $fin): void
    {
        $consulta->where('estado', '!=', 'cancelado')
                 ->where('fecha_salida', '<', $fin)
                 ->where('fecha_retorno', '>', $inicio);
    }

    // Personal de almacén solo ve sus alquileres; los demás roles ven todos
    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if ($usuario->tieneRol('almacen')) {
            $consulta->where('personal_almacen_id',
                             $usuario->personalAlmacen?->id ?? 0);
        }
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
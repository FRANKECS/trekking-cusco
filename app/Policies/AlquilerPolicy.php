<?php

namespace App\Policies;

use App\Models\Alquiler;
use App\Models\User;

class AlquilerPolicy
{
    public function view(User $user, Alquiler $alquiler): bool
    {
        if ($user->tieneRol('almacen')) {
            return $user->personalAlmacen?->id === $alquiler->personal_almacen_id;
        }

        return true;
    }

    public function update(User $user, Alquiler $alquiler): bool
    {
        return $user->tieneRol('administrador', 'atencion') && $alquiler->esEditable();
    }

    public function cambiarEstado(User $user, Alquiler $alquiler): bool
    {
        if ($user->tieneRol('almacen')
            && $user->personalAlmacen?->id !== $alquiler->personal_almacen_id) {
            return false;
        }

        return count($alquiler->transicionesPermitidas()) > 0;
    }
}
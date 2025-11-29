<?php

namespace App\Policies;

use App\Models\Reunion;
use App\Models\User;

class ReunionPolicy
{
    /**
     * Determine whether the user can view any models.
     * 
     * Todos los usuarios autenticados pueden ver reuniones.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * 
     * Todos los usuarios autenticados pueden ver una reunión específica.
     */
    public function view(User $user, Reunion $reunion): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * 
     * Solo los secretarios pueden crear reuniones.
     */
    public function create(User $user): bool
    {
        return $user->isSecretario();
    }

    /**
     * Determine whether the user can update the model.
     * 
     * Solo los secretarios pueden editar reuniones, y solo si la reunión puede editarse
     * (no tiene acta aprobada).
     */
    public function update(User $user, Reunion $reunion): bool
    {
        if (!$user->isSecretario()) {
            return false;
        }

        // No se puede editar si tiene acta aprobada
        return $reunion->puedeEditarse();
    }

    /**
     * Determine whether the user can delete the model.
     * 
     * Solo los secretarios pueden eliminar reuniones.
     * No se pueden eliminar reuniones que tengan asistencias registradas.
     */
    public function delete(User $user, Reunion $reunion): bool
    {
        if (!$user->isSecretario()) {
            return false;
        }

        // No se puede eliminar si tiene asistencias registradas
        return $reunion->asistencias()->count() === 0;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Reunion $reunion): bool
    {
        return $user->isSecretario();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Reunion $reunion): bool
    {
        return $user->isSecretario();
    }
}

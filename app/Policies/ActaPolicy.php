<?php

namespace App\Policies;

use App\Models\Acta;
use App\Models\User;

class ActaPolicy
{
    /**
     * Determine whether the user can view any models.
     * 
     * Todos los usuarios autenticados pueden ver actas.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * 
     * Todos los usuarios autenticados pueden ver un acta específica.
     */
    public function view(User $user, Acta $acta): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * 
     * Solo los secretarios pueden crear actas.
     */
    public function create(User $user): bool
    {
        return $user->isSecretario();
    }

    /**
     * Determine whether the user can update the model.
     * 
     * Solo los secretarios pueden editar actas.
     * Solo se pueden editar actas en borrador (no aprobadas).
     */
    public function update(User $user, Acta $acta): bool
    {
        if (!$user->isSecretario()) {
            return false;
        }

        // Solo se puede editar si está en borrador
        return $acta->puedeEditarse();
    }

    /**
     * Determine whether the user can delete the model.
     * 
     * Solo los secretarios pueden eliminar actas.
     * Solo se pueden eliminar actas en borrador.
     */
    public function delete(User $user, Acta $acta): bool
    {
        if (!$user->isSecretario()) {
            return false;
        }

        // Solo se puede eliminar si está en borrador
        return $acta->estaEnBorrador();
    }

    /**
     * Determine whether the user can approve the acta.
     * 
     * Solo los secretarios pueden aprobar actas.
     * Solo se pueden aprobar actas en borrador.
     */
    public function approve(User $user, Acta $acta): bool
    {
        if (!$user->isSecretario()) {
            return false;
        }

        // Solo se puede aprobar si está en borrador
        return $acta->estaEnBorrador();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Acta $acta): bool
    {
        return $user->isSecretario();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Acta $acta): bool
    {
        return $user->isSecretario() && $acta->estaEnBorrador();
    }
}

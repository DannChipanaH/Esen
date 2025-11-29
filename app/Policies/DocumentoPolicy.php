<?php

namespace App\Policies;

use App\Models\Documento;
use App\Models\User;

class DocumentoPolicy
{
    /**
     * Determine whether the user can view any models.
     * 
     * Todos los usuarios autenticados pueden ver documentos.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * 
     * Todos los usuarios autenticados pueden ver un documento específico.
     */
    public function view(User $user, Documento $documento): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     * 
     * Solo los secretarios pueden subir documentos.
     */
    public function create(User $user): bool
    {
        return $user->isSecretario();
    }

    /**
     * Determine whether the user can update the model.
     * 
     * Solo los secretarios pueden editar documentos.
     * Solo pueden editar documentos que ellos subieron.
     */
    public function update(User $user, Documento $documento): bool
    {
        if (!$user->isSecretario()) {
            return false;
        }

        // Solo puede editar documentos que él subió
        return $documento->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     * 
     * Solo los secretarios pueden eliminar documentos.
     * Solo pueden eliminar documentos que ellos subieron.
     */
    public function delete(User $user, Documento $documento): bool
    {
        if (!$user->isSecretario()) {
            return false;
        }

        // Solo puede eliminar documentos que él subió
        return $documento->user_id === $user->id;
    }

    /**
     * Determine whether the user can download the document.
     * 
     * Todos los usuarios autenticados pueden descargar documentos.
     */
    public function download(User $user, Documento $documento): bool
    {
        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Documento $documento): bool
    {
        return $user->isSecretario();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Documento $documento): bool
    {
        return $user->isSecretario() && $documento->user_id === $user->id;
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAsistenciaRequest;
use App\Http\Requests\UpdateAsistenciaRequest;
use App\Models\Asistencia;
use App\Models\Reunion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    /**
     * Mostrar formulario para marcar asistencias de una reunión
     */
    public function create(Reunion $reunion): View
    {
        // Verificar que el usuario es secretario
        if (!auth()->user()->isSecretario()) {
            abort(403, 'Solo los secretarios pueden marcar asistencias.');
        }

        // Obtener todos los miembros activos
        $miembros = User::miembros()->activos()->orderBy('name')->get();

        // Obtener asistencias ya registradas para esta reunión
        $asistenciasRegistradas = Asistencia::where('reunion_id', $reunion->id)
            ->pluck('estado', 'user_id')
            ->toArray();

        return view('asistencias.create', [
            'reunion' => $reunion,
            'miembros' => $miembros,
            'asistenciasRegistradas' => $asistenciasRegistradas,
        ]);
    }

    /**
     * Guardar asistencias de una reunión
     */
    public function store(StoreAsistenciaRequest $request, Reunion $reunion): RedirectResponse
    {
        // Procesar cada asistencia
        foreach ($request->asistencias as $asistenciaData) {
            // Verificar si ya existe una asistencia para este usuario en esta reunión
            $asistencia = Asistencia::where('reunion_id', $reunion->id)
                ->where('user_id', $asistenciaData['user_id'])
                ->first();

            $horaMarcado = $asistenciaData['estado'] === 'presente' ? now() : null;

            if ($asistencia) {
                // Actualizar asistencia existente
                $asistencia->update([
                    'estado' => $asistenciaData['estado'],
                    'hora_marcado' => $horaMarcado,
                    'observaciones' => $asistenciaData['observaciones'] ?? null,
                ]);
            } else {
                // Crear nueva asistencia
                Asistencia::create([
                    'reunion_id' => $reunion->id,
                    'user_id' => $asistenciaData['user_id'],
                    'estado' => $asistenciaData['estado'],
                    'hora_marcado' => $horaMarcado,
                    'observaciones' => $asistenciaData['observaciones'] ?? null,
                ]);
            }
        }

        return redirect()->route('reuniones.show', $reunion)
            ->with('success', 'Asistencias registradas exitosamente.');
    }

    /**
     * Actualizar una asistencia individual
     */
    public function update(UpdateAsistenciaRequest $request, Asistencia $asistencia): RedirectResponse
    {
        $horaMarcado = $request->estado === 'presente' ? now() : null;

        $asistencia->update([
            'estado' => $request->estado,
            'hora_marcado' => $horaMarcado,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('reuniones.show', $asistencia->reunion_id)
            ->with('success', 'Asistencia actualizada exitosamente.');
    }

    /**
     * Eliminar una asistencia
     */
    public function destroy(Asistencia $asistencia): RedirectResponse
    {
        if (!auth()->user()->isSecretario()) {
            abort(403, 'Solo los secretarios pueden eliminar asistencias.');
        }

        $reunionId = $asistencia->reunion_id;
        $asistencia->delete();

        return redirect()->route('reuniones.show', $reunionId)
            ->with('success', 'Asistencia eliminada exitosamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MiAsistenciaController extends Controller
{
    /**
     * Mostrar el historial de asistencias del usuario autenticado
     */
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Asistencia::where('user_id', $user->id)
            ->with(['reunion.creador', 'reunion.acta'])
            ->orderBy('created_at', 'desc');

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por fecha desde
        if ($request->filled('fecha_desde')) {
            $query->whereHas('reunion', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '>=', $request->fecha_desde);
            });
        }

        // Filtro por fecha hasta
        if ($request->filled('fecha_hasta')) {
            $query->whereHas('reunion', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '<=', $request->fecha_hasta);
            });
        }

        $asistencias = $query->paginate(15);

        // Calcular estadísticas
        $estadisticas = [
            'total' => Asistencia::where('user_id', $user->id)->count(),
            'presentes' => Asistencia::where('user_id', $user->id)->where('estado', 'presente')->count(),
            'faltas' => Asistencia::where('user_id', $user->id)->where('estado', 'falta')->count(),
            'licencias' => Asistencia::where('user_id', $user->id)->where('estado', 'licencia')->count(),
        ];

        return view('asistencias.mi-historial', [
            'asistencias' => $asistencias,
            'estadisticas' => $estadisticas,
            'filtros' => $request->only(['estado', 'fecha_desde', 'fecha_hasta']),
        ]);
    }
}

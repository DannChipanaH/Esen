<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReunionRequest;
use App\Http\Requests\UpdateReunionRequest;
use App\Models\Reunion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReunionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Reunion::class);

        $query = Reunion::with(['creador', 'acta'])
            ->withCount('asistencias')
            ->ordenadasPorFecha('desc');

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por fecha
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_hasta);
        }

        // Búsqueda por título
        if ($request->filled('buscar')) {
            $query->where('titulo', 'like', '%' . $request->buscar . '%');
        }

        $reuniones = $query->paginate(15);

        return view('reuniones.index', [
            'reuniones' => $reuniones,
            'filtros' => $request->only(['estado', 'fecha_desde', 'fecha_hasta', 'buscar']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create', Reunion::class);

        return view('reuniones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReunionRequest $request): RedirectResponse
    {
        $reunion = Reunion::create([
            'titulo' => $request->titulo,
            'fecha_hora' => $request->fecha_hora,
            'lugar' => $request->lugar,
            'agenda' => $request->agenda,
            'estado' => $request->estado ?? 'programada',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('reuniones.show', $reunion)
            ->with('success', 'Reunión creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reunion $reunion): View
    {
        $this->authorize('view', $reunion);

        $reunion->load([
            'creador',
            'acta.aprobador',
            'asistencias.user' => function ($query) {
                $query->orderBy('name');
            }
        ]);

        $estadisticas = [
            'presentes' => $reunion->asistencias()->where('estado', 'presente')->count(),
            'faltas' => $reunion->asistencias()->where('estado', 'falta')->count(),
            'licencias' => $reunion->asistencias()->where('estado', 'licencia')->count(),
            'total' => $reunion->asistencias()->count(),
        ];

        return view('reuniones.show', [
            'reunion' => $reunion,
            'estadisticas' => $estadisticas,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reunion $reunion): View
    {
        $this->authorize('update', $reunion);

        return view('reuniones.edit', [
            'reunion' => $reunion,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReunionRequest $request, Reunion $reunion): RedirectResponse
    {
        $reunion->update([
            'titulo' => $request->titulo,
            'fecha_hora' => $request->fecha_hora,
            'lugar' => $request->lugar,
            'agenda' => $request->agenda,
            'estado' => $request->estado,
        ]);

        return redirect()->route('reuniones.show', $reunion)
            ->with('success', 'Reunión actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reunion $reunion): RedirectResponse
    {
        $this->authorize('delete', $reunion);

        $titulo = $reunion->titulo;
        $reunion->delete();

        return redirect()->route('reuniones.index')
            ->with('success', "La reunión '{$titulo}' ha sido eliminada exitosamente.");
    }
}

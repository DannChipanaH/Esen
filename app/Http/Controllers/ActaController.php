<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActaRequest;
use App\Http\Requests\UpdateActaRequest;
use App\Models\Acta;
use App\Models\Reunion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ActaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Acta::class);

        $query = Acta::with(['reunion', 'aprobador']);

        // Filtro por código de acta
        if ($request->filled('codigo')) {
            $query->where('codigo_acta', 'like', '%' . $request->codigo . '%');
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado_acta', $request->estado);
        }

        // Filtro por rango de fechas
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $actas = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('actas.index', compact('actas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $this->authorize('create', Acta::class);

        // Obtener ID de reunión desde query string
        $reunion_id = $request->query('reunion_id');
        
        if (!$reunion_id) {
            return redirect()->route('reuniones.index')
                ->with('error', 'Debe seleccionar una reunión para crear el acta.');
        }

        $reunion = Reunion::with('creador')->findOrFail($reunion_id);

        // Verificar que la reunión no tenga ya un acta
        if ($reunion->acta) {
            return redirect()->route('actas.show', $reunion->acta)
                ->with('error', 'Esta reunión ya tiene un acta registrada.');
        }

        // Generar código de acta automáticamente
        $codigoActa = Acta::generarCodigoActa();

        return view('actas.create', compact('reunion', 'codigoActa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreActaRequest $request)
    {
        $validated = $request->validated();

        // Generar código de acta
        $validated['codigo_acta'] = Acta::generarCodigoActa();
        $validated['estado_acta'] = 'borrador';

        // Manejar archivo adjunto si existe
        if ($request->hasFile('ruta_archivo')) {
            $path = $request->file('ruta_archivo')->store('actas', 'public');
            $validated['ruta_archivo'] = $path;
        }

        $acta = Acta::create($validated);

        return redirect()->route('actas.show', $acta)
            ->with('success', 'Acta creada exitosamente como borrador.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Acta $acta)
    {
        $this->authorize('view', $acta);

        $acta->load(['reunion.creador', 'aprobador']);

        return view('actas.show', compact('acta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Acta $acta)
    {
        $this->authorize('update', $acta);

        $acta->load('reunion.creador');

        return view('actas.edit', compact('acta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateActaRequest $request, Acta $acta)
    {
        $validated = $request->validated();

        // Manejar archivo adjunto si existe
        if ($request->hasFile('ruta_archivo')) {
            // Eliminar archivo anterior si existe
            if ($acta->ruta_archivo) {
                Storage::disk('public')->delete($acta->ruta_archivo);
            }

            $path = $request->file('ruta_archivo')->store('actas', 'public');
            $validated['ruta_archivo'] = $path;
        }

        $acta->update($validated);

        return redirect()->route('actas.show', $acta)
            ->with('success', 'Acta actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Acta $acta)
    {
        $this->authorize('delete', $acta);

        // Eliminar archivo adjunto si existe
        if ($acta->ruta_archivo) {
            Storage::disk('public')->delete($acta->ruta_archivo);
        }

        $acta->delete();

        return redirect()->route('actas.index')
            ->with('success', 'Acta eliminada exitosamente.');
    }

    /**
     * Approve the acta (change state from borrador to aprobada).
     */
    public function approve(Acta $acta)
    {
        $this->authorize('approve', $acta);

        $acta->update([
            'estado_acta' => 'aprobada',
            'fecha_aprobacion' => now(),
            'aprobada_por' => auth()->id(),
        ]);

        return redirect()->route('actas.show', $acta)
            ->with('success', 'Acta aprobada exitosamente. Ya no podrá ser modificada.');
    }

    /**
     * Download the acta as PDF.
     */
    public function download(Acta $acta)
    {
        $this->authorize('view', $acta);

        $acta->load(['reunion.creador', 'aprobador']);

        $pdf = Pdf::loadView('actas.pdf', compact('acta'));
        
        return $pdf->download($acta->codigo_acta . '.pdf');
    }
}

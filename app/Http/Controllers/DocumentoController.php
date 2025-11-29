<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentoRequest;
use App\Http\Requests\UpdateDocumentoRequest;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Documento::class);

        $query = Documento::with('user');

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        // Filtro por rango de fechas del documento
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_documento', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_documento', '<=', $request->fecha_hasta);
        }

        // Búsqueda por título
        if ($request->filled('search')) {
            $query->where('titulo', 'like', '%' . $request->search . '%');
        }

        $documentos = $query->orderBy('created_at', 'desc')->paginate(15);

        // Estadísticas por categoría
        $stats = [
            'total' => Documento::count(),
            'curriculos' => Documento::where('categoria', 'curriculo')->count(),
            'resoluciones' => Documento::where('categoria', 'resolucion')->count(),
            'otros' => Documento::where('categoria', 'otro')->count(),
        ];

        return view('documentos.index', compact('documentos', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Documento::class);

        return view('documentos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDocumentoRequest $request)
    {
        $validated = $request->validated();

        // Procesar archivo
        if ($request->hasFile('archivo')) {
            $file = $request->file('archivo');
            
            // Organizar por año/mes para mejor organización
            $year = date('Y');
            $month = date('m');
            $path = $file->store("documentos/{$year}/{$month}", 'public');
            
            // Guardar información del archivo
            $validated['ruta_archivo'] = $path;
            $validated['tipo_archivo'] = $file->getClientOriginalExtension();
            $validated['nombre_archivo_original'] = $file->getClientOriginalName();
            $validated['tamaño_archivo'] = $file->getSize();
        }

        // Asociar al usuario autenticado
        $validated['user_id'] = auth()->id();

        $documento = Documento::create($validated);

        return redirect()->route('documentos.show', $documento)
            ->with('success', 'Documento subido exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Documento $documento)
    {
        $this->authorize('view', $documento);

        $documento->load('user');

        return view('documentos.show', compact('documento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Documento $documento)
    {
        $this->authorize('update', $documento);

        $documento->load('user');

        return view('documentos.edit', compact('documento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDocumentoRequest $request, Documento $documento)
    {
        $validated = $request->validated();

        // Solo actualizar metadatos, NO el archivo
        $documento->update($validated);

        return redirect()->route('documentos.show', $documento)
            ->with('success', 'Documento actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Documento $documento)
    {
        $this->authorize('delete', $documento);

        // Eliminar archivo físico
        if ($documento->ruta_archivo) {
            Storage::disk('public')->delete($documento->ruta_archivo);
        }

        $documento->delete();

        return redirect()->route('documentos.index')
            ->with('success', 'Documento eliminado exitosamente.');
    }

    /**
     * Download the document file.
     */
    public function download(Documento $documento)
    {
        $this->authorize('download', $documento);

        if (!$documento->ruta_archivo) {
            return redirect()->back()
                ->with('error', 'No hay archivo disponible para descargar.');
        }

        $filePath = storage_path('app/public/' . $documento->ruta_archivo);

        if (!file_exists($filePath)) {
            return redirect()->back()
                ->with('error', 'El archivo no se encuentra disponible.');
        }

        return Storage::disk('public')->download(
            $documento->ruta_archivo,
            $documento->nombre_archivo_original ?? $documento->titulo . '.' . $documento->tipo_archivo
        );
    }
}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalle del Documento') }}
            </h2>
            <a href="{{ route('documentos.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                ← Volver al Repositorio
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Información del Documento -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Información del Documento</h3>
                            
                            <!-- Título -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Título</label>
                                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $documento->titulo }}</p>
                            </div>

                            <!-- Categoría -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Categoría</label>
                                <div class="mt-1">
                                    @if($documento->categoria === 'curriculo')
                                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            Currículo
                                        </span>
                                    @elseif($documento->categoria === 'resolucion')
                                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Resolución
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Otro
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Descripción -->
                            @if($documento->descripcion)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Descripción</label>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $documento->descripcion }}</p>
                                </div>
                            @endif

                            <!-- Fecha del Documento -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Fecha del Documento</label>
                                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $documento->fecha_documento->format('d/m/Y') }}</p>
                            </div>

                            <hr class="my-4 border-gray-300 dark:border-gray-600">

                            <!-- Información del Archivo -->
                            <h4 class="font-semibold mb-3 text-gray-900 dark:text-gray-100">Información del Archivo</h4>
                            
                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Nombre Original</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 break-all">{{ $documento->nombre_archivo_original }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Tipo</label>
                                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ strtoupper($documento->tipo_archivo) }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Tamaño</label>
                                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $documento->tamaño_formateado }}</p>
                            </div>

                            <hr class="my-4 border-gray-300 dark:border-gray-600">

                            <!-- Información de Subida -->
                            <h4 class="font-semibold mb-3 text-gray-900 dark:text-gray-100">Información de Subida</h4>
                            
                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Subido por</label>
                                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $documento->user->name }}</p>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Fecha de Subida</label>
                                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $documento->created_at->format('d/m/Y H:i') }}</p>
                            </div>

                            <!-- Botones de Acción -->
                            <div class="space-y-2">
                                <a href="{{ route('documentos.download', $documento) }}" 
                                   class="w-full inline-flex justify-center items-center bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Descargar Documento
                                </a>

                                @can('update', $documento)
                                    <a href="{{ route('documentos.edit', $documento) }}" 
                                       class="w-full inline-flex justify-center items-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Editar Metadatos
                                    </a>
                                @endcan

                                @can('delete', $documento)
                                    <form method="POST" 
                                          action="{{ route('documentos.destroy', $documento) }}" 
                                          onsubmit="return confirm('¿Está seguro de eliminar este documento? Esta acción no se puede deshacer y eliminará el archivo permanentemente.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full inline-flex justify-center items-center bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Eliminar Documento
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vista Previa del Documento (para PDFs) -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Vista Previa</h3>
                            
                            @if(strtolower($documento->tipo_archivo) === 'pdf')
                                <div class="border border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden" style="height: 800px;">
                                    <iframe 
                                        src="{{ asset('storage/' . $documento->ruta_archivo) }}" 
                                        class="w-full h-full"
                                        frameborder="0">
                                    </iframe>
                                </div>
                            @else
                                <div class="text-center py-12 bg-gray-50 dark:bg-gray-700 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600">
                                    <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                                        Vista previa no disponible para archivos {{ strtoupper($documento->tipo_archivo) }}
                                    </p>
                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                        Por favor, descargue el archivo para verlo en su dispositivo.
                                    </p>
                                    <a href="{{ route('documentos.download', $documento) }}" 
                                       class="mt-4 inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                        Descargar Archivo
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

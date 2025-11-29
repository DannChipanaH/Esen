<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Editar Documento') }}
            </h2>
            <a href="{{ route('documentos.show', $documento) }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Información del Archivo Actual -->
            <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">Archivo Actual</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Nombre:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $documento->nombre_archivo_original }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Tamaño:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $documento->tamaño_formateado }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Tipo:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ strtoupper($documento->tipo_archivo) }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Subido:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $documento->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
                <div class="mt-3 p-3 bg-yellow-50 dark:bg-yellow-900 rounded border border-yellow-200 dark:border-yellow-700">
                    <p class="text-sm text-yellow-800 dark:text-yellow-200">
                        <strong>Nota:</strong> No se puede cambiar el archivo subido. Solo puedes editar los metadatos (título, descripción, categoría y fecha).
                    </p>
                </div>
            </div>

            <!-- Formulario de Edición -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('documentos.update', $documento) }}">
                        @csrf
                        @method('PUT')

                        <!-- Título -->
                        <div class="mb-6">
                            <label for="titulo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Título del Documento <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="titulo" 
                                name="titulo" 
                                value="{{ old('titulo', $documento->titulo) }}"
                                required
                                maxlength="255"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('titulo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="mb-6">
                            <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Descripción (Opcional)
                            </label>
                            <textarea 
                                id="descripcion" 
                                name="descripcion" 
                                rows="4"
                                maxlength="1000"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('descripcion', $documento->descripcion) }}</textarea>
                            @error('descripcion')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Máximo 1000 caracteres.
                            </p>
                        </div>

                        <!-- Categoría -->
                        <div class="mb-6">
                            <label for="categoria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Categoría <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="categoria" 
                                name="categoria" 
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="curriculo" {{ old('categoria', $documento->categoria) === 'curriculo' ? 'selected' : '' }}>Currículo</option>
                                <option value="resolucion" {{ old('categoria', $documento->categoria) === 'resolucion' ? 'selected' : '' }}>Resolución</option>
                                <option value="otro" {{ old('categoria', $documento->categoria) === 'otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('categoria')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha del Documento -->
                        <div class="mb-6">
                            <label for="fecha_documento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Fecha del Documento <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="fecha_documento" 
                                name="fecha_documento" 
                                value="{{ old('fecha_documento', $documento->fecha_documento->format('Y-m-d')) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('fecha_documento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('documentos.show', $documento) }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                Actualizar Documento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Subir Documento') }}
            </h2>
            <a href="{{ route('documentos.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Formulario de Subida -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('documentos.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Título -->
                        <div class="mb-6">
                            <label for="titulo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Título del Documento <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="titulo" 
                                name="titulo" 
                                value="{{ old('titulo') }}"
                                required
                                maxlength="255"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ej: Currículo de Enfermería 2025">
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
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Descripción breve del documento...">{{ old('descripcion') }}</textarea>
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
                                <option value="">Seleccione una categoría</option>
                                <option value="curriculo" {{ old('categoria') === 'curriculo' ? 'selected' : '' }}>Currículo</option>
                                <option value="resolucion" {{ old('categoria') === 'resolucion' ? 'selected' : '' }}>Resolución</option>
                                <option value="otro" {{ old('categoria') === 'otro' ? 'selected' : '' }}>Otro</option>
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
                                value="{{ old('fecha_documento', date('Y-m-d')) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('fecha_documento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Fecha del documento (no la fecha de subida).
                            </p>
                        </div>

                        <!-- Archivo -->
                        <div class="mb-6">
                            <label for="archivo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Archivo <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="file" 
                                id="archivo" 
                                name="archivo"
                                accept=".pdf,.doc,.docx"
                                required
                                class="mt-1 block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100">
                            @error('archivo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Formatos permitidos: PDF, DOC, DOCX. Tamaño máximo: 20MB.
                            </p>
                            
                            <!-- Preview del nombre del archivo -->
                            <div id="file-info" class="mt-2 hidden">
                                <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-3">
                                    <p class="text-sm text-blue-900 dark:text-blue-100">
                                        <strong>Archivo seleccionado:</strong> <span id="file-name"></span>
                                    </p>
                                    <p class="text-xs text-blue-700 dark:text-blue-300 mt-1">
                                        <strong>Tamaño:</strong> <span id="file-size"></span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('documentos.index') }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                Subir Documento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Preview de archivo seleccionado
        document.getElementById('archivo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const fileInfo = document.getElementById('file-info');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');
            
            if (file) {
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileInfo.classList.remove('hidden');
            } else {
                fileInfo.classList.add('hidden');
            }
        });
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }
    </script>
    @endpush
</x-app-layout>

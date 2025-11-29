<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Crear Acta') }}
            </h2>
            <a href="{{ route('reuniones.show', $reunion) }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Información de la Reunión -->
            <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">Información de la Reunión</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Título:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $reunion->titulo }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Fecha:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $reunion->fecha_hora->format('d/m/Y H:i') }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Lugar:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $reunion->lugar }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Creada por:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $reunion->creador->name }}</span>
                    </div>
                </div>
            </div>

            <!-- Formulario de Creación -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('actas.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="reunion_id" value="{{ $reunion->id }}">

                        <!-- Código de Acta (Generado Automáticamente) -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Código de Acta (Generado Automáticamente)
                            </label>
                            <div class="bg-gray-100 dark:bg-gray-700 p-3 rounded-md">
                                <span class="text-lg font-mono font-bold text-gray-900 dark:text-gray-100">
                                    {{ $codigoActa }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                Este código se asignará automáticamente al guardar el acta.
                            </p>
                        </div>

                        <!-- Contenido del Acta -->
                        <div class="mb-6">
                            <label for="contenido" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Contenido del Acta <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="contenido" 
                                name="contenido" 
                                rows="15"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('contenido') }}</textarea>
                            @error('contenido')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Mínimo 100 caracteres. Use el editor para dar formato al texto.
                            </p>
                        </div>

                        <!-- Archivo Adjunto (Opcional) -->
                        <div class="mb-6">
                            <label for="ruta_archivo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Archivo Adjunto (Opcional)
                            </label>
                            <input 
                                type="file" 
                                id="ruta_archivo" 
                                name="ruta_archivo"
                                accept=".pdf,.doc,.docx"
                                class="mt-1 block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100">
                            @error('ruta_archivo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Formatos permitidos: PDF, DOC, DOCX. Tamaño máximo: 20MB.
                            </p>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('reuniones.show', $reunion) }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                Guardar como Borrador
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#contenido',
            height: 500,
            menubar: true,
            language: 'es',
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
                'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'table', 'code', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | formatselect | ' +
                'bold italic underline strikethrough | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'link table | removeformat | code | help',
            content_style: 'body { font-family: Arial, sans-serif; line-height: 1.6; }',
            branding: false,
        });
    </script>
    @endpush
</x-app-layout>

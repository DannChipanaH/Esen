<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Editar Acta') }}
            </h2>
            <a href="{{ route('actas.show', $acta) }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Advertencia -->
            <div class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                            Esta acta está en borrador
                        </h3>
                        <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                            Una vez aprobada, no podrá ser modificada. Asegúrese de que toda la información es correcta antes de aprobarla.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Información del Acta -->
            <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">Información del Acta</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Código:</span>
                        <span class="text-blue-900 dark:text-blue-100 font-mono">{{ $acta->codigo_acta }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Reunión:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $acta->reunion->titulo }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Fecha Reunión:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $acta->reunion->fecha_hora->format('d/m/Y H:i') }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-blue-800 dark:text-blue-200">Lugar:</span>
                        <span class="text-blue-900 dark:text-blue-100">{{ $acta->reunion->lugar }}</span>
                    </div>
                </div>
            </div>

            <!-- Formulario de Edición -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('actas.update', $acta) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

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
                            >{{ old('contenido', $acta->contenido) }}</textarea>
                            @error('contenido')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Archivo Adjunto Actual -->
                        @if($acta->ruta_archivo)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Archivo Actual
                                </label>
                                <div class="flex items-center gap-2">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    <a href="{{ Storage::url($acta->ruta_archivo) }}" 
                                       target="_blank"
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        Ver archivo adjunto
                                    </a>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">
                                    Si sube un nuevo archivo, reemplazará el actual.
                                </p>
                            </div>
                        @endif

                        <!-- Nuevo Archivo Adjunto (Opcional) -->
                        <div class="mb-6">
                            <label for="ruta_archivo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ $acta->ruta_archivo ? 'Reemplazar Archivo' : 'Archivo Adjunto' }} (Opcional)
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
                            <a href="{{ route('actas.show', $acta) }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                Actualizar Acta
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

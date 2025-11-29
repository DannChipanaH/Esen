<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Nueva Reunión') }}
            </h2>
            <a href="{{ route('reuniones.index') }}" class="text-gray-600 hover:text-gray-900">
                ← Volver a Reuniones
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('reuniones.store') }}">
                        @csrf

                        <!-- Título -->
                        <div class="mb-4">
                            <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">
                                Título <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="titulo" 
                                   id="titulo" 
                                   value="{{ old('titulo') }}"
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('titulo') border-red-500 @enderror">
                            @error('titulo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha y Hora -->
                        <div class="mb-4">
                            <label for="fecha_hora" class="block text-sm font-medium text-gray-700 mb-1">
                                Fecha y Hora <span class="text-red-500">*</span>
                            </label>
                            <input type="datetime-local" 
                                   name="fecha_hora" 
                                   id="fecha_hora" 
                                   value="{{ old('fecha_hora') }}"
                                   required
                                   min="{{ now()->format('Y-m-d\TH:i') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('fecha_hora') border-red-500 @enderror">
                            @error('fecha_hora')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Lugar -->
                        <div class="mb-4">
                            <label for="lugar" class="block text-sm font-medium text-gray-700 mb-1">
                                Lugar
                            </label>
                            <input type="text" 
                                   name="lugar" 
                                   id="lugar" 
                                   value="{{ old('lugar') }}"
                                   placeholder="Ej: Sala de Reuniones Principal"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('lugar') border-red-500 @enderror">
                            @error('lugar')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div class="mb-4">
                            <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">
                                Estado <span class="text-red-500">*</span>
                            </label>
                            <select name="estado" 
                                    id="estado" 
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('estado') border-red-500 @enderror">
                                <option value="programada" {{ old('estado', 'programada') == 'programada' ? 'selected' : '' }}>Programada</option>
                                <option value="en_curso" {{ old('estado') == 'en_curso' ? 'selected' : '' }}>En Curso</option>
                                <option value="finalizada" {{ old('estado') == 'finalizada' ? 'selected' : '' }}>Finalizada</option>
                                <option value="cancelada" {{ old('estado') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                            @error('estado')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Agenda -->
                        <div class="mb-4">
                            <label for="agenda" class="block text-sm font-medium text-gray-700 mb-1">
                                Agenda
                            </label>
                            <textarea name="agenda" 
                                      id="agenda" 
                                      rows="6"
                                      placeholder="Puntos a tratar en la reunión..."
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agenda') border-red-500 @enderror">{{ old('agenda') }}</textarea>
                            @error('agenda')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="flex items-center justify-end gap-4 mt-6">
                            <a href="{{ route('reuniones.index') }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                Crear Reunión
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Editar Reunión') }}
            </h2>
            <a href="{{ route('reuniones.show', $reunion) }}" class="text-gray-600 hover:text-gray-900">
                ← Volver a Detalle
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(!$reunion->puedeEditarse())
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">
                        <strong>Advertencia:</strong> Esta reunión tiene un acta aprobada y no puede ser editada.
                    </span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('reuniones.update', $reunion) }}">
                        @csrf
                        @method('PUT')

                        <!-- Título -->
                        <div class="mb-4">
                            <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">
                                Título <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="titulo" 
                                   id="titulo" 
                                   value="{{ old('titulo', $reunion->titulo) }}"
                                   required
                                   {{ !$reunion->puedeEditarse() ? 'readonly' : '' }}
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('titulo') border-red-500 @enderror {{ !$reunion->puedeEditarse() ? 'bg-gray-100' : '' }}">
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
                                   value="{{ old('fecha_hora', $reunion->fecha_hora->format('Y-m-d\TH:i')) }}"
                                   required
                                   {{ !$reunion->puedeEditarse() ? 'readonly' : '' }}
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('fecha_hora') border-red-500 @enderror {{ !$reunion->puedeEditarse() ? 'bg-gray-100' : '' }}">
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
                                   value="{{ old('lugar', $reunion->lugar) }}"
                                   placeholder="Ej: Sala de Reuniones Principal"
                                   {{ !$reunion->puedeEditarse() ? 'readonly' : '' }}
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('lugar') border-red-500 @enderror {{ !$reunion->puedeEditarse() ? 'bg-gray-100' : '' }}">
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
                                    {{ !$reunion->puedeEditarse() ? 'disabled' : '' }}
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('estado') border-red-500 @enderror {{ !$reunion->puedeEditarse() ? 'bg-gray-100' : '' }}">
                                <option value="programada" {{ old('estado', $reunion->estado) == 'programada' ? 'selected' : '' }}>Programada</option>
                                <option value="en_curso" {{ old('estado', $reunion->estado) == 'en_curso' ? 'selected' : '' }}>En Curso</option>
                                <option value="finalizada" {{ old('estado', $reunion->estado) == 'finalizada' ? 'selected' : '' }}>Finalizada</option>
                                <option value="cancelada" {{ old('estado', $reunion->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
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
                                      {{ !$reunion->puedeEditarse() ? 'readonly' : '' }}
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('agenda') border-red-500 @enderror {{ !$reunion->puedeEditarse() ? 'bg-gray-100' : '' }}">{{ old('agenda', $reunion->agenda) }}</textarea>
                            @error('agenda')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="flex items-center justify-end gap-4 mt-6">
                            <a href="{{ route('reuniones.show', $reunion) }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">
                                Cancelar
                            </a>
                            @if($reunion->puedeEditarse())
                                <button type="submit" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                    Actualizar Reunión
                                </button>
                            @else
                                <button type="button" 
                                        disabled
                                        class="bg-gray-400 text-white font-bold py-2 px-4 rounded cursor-not-allowed">
                                    No se puede editar
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


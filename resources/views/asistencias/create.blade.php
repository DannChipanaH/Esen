<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Registrar Asistencias') }}
            </h2>
            <a href="{{ route('reuniones.show', $reunion) }}" class="text-gray-600 hover:text-gray-900">
                ← Volver a Reunión
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Información de la Reunión -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <h3 class="text-lg font-semibold mb-2">{{ $reunion->titulo }}</h3>
                <p class="text-sm text-gray-600">
                    <strong>Fecha:</strong> {{ $reunion->fecha_hora->format('d/m/Y H:i') }} | 
                    <strong>Lugar:</strong> {{ $reunion->lugar ?? 'No especificado' }}
                </p>
            </div>

            <form method="POST" action="{{ route('asistencias.store', $reunion) }}" id="formAsistencias">
                @csrf

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="mb-4 flex justify-between items-center">
                            <h3 class="text-lg font-semibold">Miembros del Comité</h3>
                            <div class="flex gap-2">
                                <button type="button" onclick="marcarTodos('presente')" 
                                        class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2 px-3 rounded">
                                    Todos Presentes
                                </button>
                                <button type="button" onclick="marcarTodos('falta')" 
                                        class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-3 rounded">
                                    Todos Faltan
                                </button>
                                <button type="button" onclick="limpiarTodos()" 
                                        class="bg-gray-500 hover:bg-gray-700 text-white text-xs font-bold py-2 px-3 rounded">
                                    Limpiar
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Miembro</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Presente</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Falta</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Licencia</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($miembros as $miembro)
                                        @php
                                            $estadoActual = $asistenciasRegistradas[$miembro->id] ?? null;
                                        @endphp
                                        <tr>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $miembro->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $miembro->email }}</div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                <input type="radio" 
                                                       name="asistencias[{{ $miembro->id }}][estado]" 
                                                       value="presente" 
                                                       id="presente_{{ $miembro->id }}"
                                                       {{ $estadoActual === 'presente' ? 'checked' : '' }}
                                                       class="form-radio h-4 w-4 text-green-600">
                                                <input type="hidden" name="asistencias[{{ $miembro->id }}][user_id]" value="{{ $miembro->id }}">
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                <input type="radio" 
                                                       name="asistencias[{{ $miembro->id }}][estado]" 
                                                       value="falta" 
                                                       id="falta_{{ $miembro->id }}"
                                                       {{ $estadoActual === 'falta' ? 'checked' : ($estadoActual === null ? 'checked' : '') }}
                                                       class="form-radio h-4 w-4 text-red-600">
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                <input type="radio" 
                                                       name="asistencias[{{ $miembro->id }}][estado]" 
                                                       value="licencia" 
                                                       id="licencia_{{ $miembro->id }}"
                                                       {{ $estadoActual === 'licencia' ? 'checked' : '' }}
                                                       class="form-radio h-4 w-4 text-yellow-600">
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="text" 
                                                       name="asistencias[{{ $miembro->id }}][observaciones]" 
                                                       placeholder="Opcional"
                                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($miembros->count() === 0)
                            <div class="text-center py-8 text-gray-500">
                                No hay miembros activos en el sistema.
                            </div>
                        @endif

                        <div class="flex items-center justify-end gap-4 mt-6">
                            <a href="{{ route('reuniones.show', $reunion) }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">
                                Cancelar
                            </a>
                            @if($miembros->count() > 0)
                                <button type="submit" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                                    Guardar Asistencias
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function marcarTodos(estado) {
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                if (radio.value === estado) {
                    radio.checked = true;
                }
            });
        }

        function limpiarTodos() {
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });
            // Marcar "falta" como predeterminado
            document.querySelectorAll('input[value="falta"]').forEach(radio => {
                radio.checked = true;
            });
        }
    </script>
    @endpush
</x-app-layout>


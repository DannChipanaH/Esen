<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalle de Reunión') }}
            </h2>
            <div class="flex gap-2">
                @can('update', $reunion)
                    <a href="{{ route('reuniones.edit', $reunion) }}" 
                       class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Editar
                    </a>
                @endcan
                <a href="{{ route('reuniones.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                    ← Volver
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Información Principal -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Detalles de la Reunión -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Información de la Reunión</h3>
                            
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Título</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $reunion->titulo }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Fecha y Hora</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $reunion->fecha_hora->format('d/m/Y H:i') }}
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Lugar</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $reunion->lugar ?? 'No especificado' }}
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Estado</dt>
                                    <dd class="mt-1">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $reunion->estado === 'finalizada' ? 'bg-green-100 text-green-800' : 
                                               ($reunion->estado === 'programada' ? 'bg-blue-100 text-blue-800' : 
                                               ($reunion->estado === 'en_curso' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                            {{ ucfirst($reunion->estado) }}
                                        </span>
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Creada por</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $reunion->creador->name }}</dd>
                                </div>
                                
                                @if($reunion->agenda)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Agenda</dt>
                                    <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ $reunion->agenda }}</dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    <!-- Acta -->
                    @if($reunion->acta)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Acta</h3>
                            
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Código</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $reunion->acta->codigo_acta }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Estado</dt>
                                    <dd class="mt-1">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $reunion->acta->estado_acta === 'aprobada' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($reunion->acta->estado_acta) }}
                                        </span>
                                    </dd>
                                </div>
                                
                                @if($reunion->acta->aprobador)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Aprobada por</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $reunion->acta->aprobador->name }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Fecha de Aprobación</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $reunion->acta->fecha_aprobacion->format('d/m/Y H:i') }}
                                    </dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar: Estadísticas y Asistencias -->
                <div class="space-y-6">
                    <!-- Estadísticas -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Estadísticas de Asistencia</h3>
                            
                            <dl class="space-y-3">
                                <div class="flex justify-between">
                                    <dt class="text-sm text-gray-500">Total</dt>
                                    <dd class="text-sm font-semibold text-gray-900">{{ $estadisticas['total'] }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm text-green-600">Presentes</dt>
                                    <dd class="text-sm font-semibold text-green-600">{{ $estadisticas['presentes'] }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm text-red-600">Faltas</dt>
                                    <dd class="text-sm font-semibold text-red-600">{{ $estadisticas['faltas'] }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-sm text-yellow-600">Licencias</dt>
                                    <dd class="text-sm font-semibold text-yellow-600">{{ $estadisticas['licencias'] }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Lista de Asistencias -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Asistencias</h3>
                            
                            @if($reunion->asistencias->count() > 0)
                                <div class="space-y-2 max-h-96 overflow-y-auto">
                                    @foreach($reunion->asistencias as $asistencia)
                                        <div class="flex justify-between items-center py-2 border-b border-gray-200 last:border-b-0">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $asistencia->user->name }}</p>
                                                @if($asistencia->hora_marcado)
                                                    <p class="text-xs text-gray-500">
                                                        {{ $asistencia->hora_marcado->format('H:i') }}
                                                    </p>
                                                @endif
                                            </div>
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                {{ $asistencia->estado === 'presente' ? 'bg-green-100 text-green-800' : 
                                                   ($asistencia->estado === 'falta' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($asistencia->estado) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">No hay asistencias registradas aún.</p>
                            @endif
                        </div>
                     </div>

                    <!-- Acciones -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Acciones</h3>
                            
                            <div class="space-y-2">
                                @if(auth()->user()->isSecretario())
                                    <a href="{{ route('asistencias.create', $reunion) }}" 
                                       class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                                        {{ $reunion->asistencias->count() > 0 ? 'Editar Asistencias' : 'Marcar Asistencias' }}
                                    </a>

                                    @if(!$reunion->acta)
                                        <a href="{{ route('actas.create', ['reunion_id' => $reunion->id]) }}" 
                                           class="block w-full text-center bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-sm">
                                            📝 Crear Acta
                                        </a>
                                    @endif
                                @endif

                                @if($reunion->acta)
                                    <a href="{{ route('actas.show', $reunion->acta) }}" 
                                       class="block w-full text-center bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        Ver Acta Completa
                                    </a>
                                @endif
                                
                                @can('delete', $reunion)
                                    <form method="POST" action="{{ route('reuniones.destroy', $reunion) }}" 
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta reunión? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                                            Eliminar Reunión
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>                </div>
            </div>
        </div>
    </div>
</x-app-layout>


{{-- Dashboard para Miembros --}}

{{-- Mi Asistencia (Panel Destacado) --}}
<div class="bg-gradient-to-r from-indigo-500 to-purple-600 overflow-hidden shadow-lg sm:rounded-lg mb-6">
    <div class="p-8 text-white">
        <h3 class="text-2xl font-bold mb-4">Mi Asistencia</h3>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                <div class="text-5xl font-bold">{{ number_format($miAsistenciaPorcentaje, 1) }}%</div>
                <div class="text-sm mt-2 opacity-90">Asistencia</div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold">{{ $misReunionesTotal }}</div>
                <div class="text-sm mt-2 opacity-90">Total Reuniones</div>
            </div>
            <div class="bg-green-500 bg-opacity-40 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold">{{ $misPresentes }}</div>
                <div class="text-sm mt-2 opacity-90">Presentes</div>
            </div>
            <div class="bg-red-500 bg-opacity-40 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold">{{ $misFaltas }}</div>
                <div class="text-sm mt-2 opacity-90">Faltas</div>
            </div>
            <div class="bg-yellow-500 bg-opacity-40 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold">{{ $misLicencias }}</div>
                <div class="text-sm mt-2 opacity-90">Licencias</div>
            </div>
        </div>
    </div>
</div>

{{-- Grid de 2 Columnas --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Mis Próximas Reuniones --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Mis Próximas Reuniones</h3>
            @if($misProximasReuniones->count() > 0)
                <div class="space-y-3">
                    @foreach($misProximasReuniones as $reunion)
                        <div class="border-l-4 border-indigo-500 pl-4 py-2">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ $reunion->titulo }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        📅 {{ $reunion->fecha_hora->format('d/m/Y H:i') }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        📍 {{ $reunion->lugar }}
                                    </p>
                                    @if($reunion->asistencias->isNotEmpty())
                                        <div class="mt-1">
                                            @php $miAsistencia = $reunion->asistencias->first(); @endphp
                                            @if($miAsistencia->estado === 'presente')
                                                <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs">✓ Marcado como Presente</span>
                                            @elseif($miAsistencia->estado === 'falta')
                                                <span class="px-2 py-0.5 bg-red-100 text-red-800 rounded text-xs">✗ Marcado como Falta</span>
                                            @else
                                                <span class="px-2 py-0.5 bg-yellow-100 text-yellow-800 rounded text-xs">⚠ Licencia</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <a href="{{ route('reuniones.show', $reunion) }}" 
                                   class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                    Ver →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('mis-asistencias.index') }}" 
                       class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                        Ver mi historial completo →
                    </a>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">No hay reuniones programadas</p>
                <div class="mt-4 text-center">
                    <a href="{{ route('reuniones.index') }}" 
                       class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                        Ver todas las reuniones →
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Última Acta Aprobada + Documentos Recientes --}}
    <div class="space-y-6">
        {{-- Última Acta Aprobada --}}
        @if($ultimaActaAprobada)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Última Acta Aprobada</h3>
                    <div class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold text-green-900 dark:text-green-100 text-lg">
                                    {{ $ultimaActaAprobada->codigo_acta }}
                                </h4>
                                <p class="text-sm text-green-700 dark:text-green-300 mt-1">
                                    {{ $ultimaActaAprobada->reunion->titulo }}
                                </p>
                                <p class="text-xs text-green-600 dark:text-green-400 mt-2">
                                    Aprobada el {{ $ultimaActaAprobada->fecha_aprobacion->format('d/m/Y') }}
                                </p>
                            </div>
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('actas.show', $ultimaActaAprobada) }}" 
                               class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded">
                                Ver Acta
                            </a>
                            <a href="{{ route('actas.download', $ultimaActaAprobada) }}" 
                               class="inline-flex items-center px-3 py-2 bg-white hover:bg-gray-50 text-green-700 text-sm font-medium rounded border border-green-300">
                                Descargar PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Documentos Recientes --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Documentos Recientes</h3>
                @if($documentosRecientes->count() > 0)
                    <div class="space-y-2">
                        @foreach($documentosRecientes as $documento)
                            <div class="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700 last:border-0">
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100 text-sm">{{ Str::limit($documento->titulo, 40) }}</h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        @if($documento->categoria === 'curriculo')
                                            <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded">Currículo</span>
                                        @elseif($documento->categoria === 'resolucion')
                                            <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded">Resolución</span>
                                        @else
                                            <span class="px-2 py-0.5 bg-gray-100 text-gray-800 rounded">Otro</span>
                                        @endif
                                        • {{ $documento->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <a href="{{ route('documentos.show', $documento) }}" 
                                   class="text-purple-600 hover:text-purple-900 text-sm ml-2">
                                    Ver →
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('documentos.index') }}" 
                           class="text-purple-600 hover:text-purple-900 text-sm font-medium">
                            Ver todos los documentos →
                        </a>
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 text-center py-4">No hay documentos disponibles</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Accesos Rápidos --}}
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Accesos Rápidos</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('mis-asistencias.index') }}" 
               class="flex flex-col items-center justify-center p-4 bg-indigo-50 dark:bg-indigo-900 hover:bg-indigo-100 dark:hover:bg-indigo-800 rounded-lg border border-indigo-200 dark:border-indigo-700 transition">
                <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="text-sm font-medium text-indigo-900 dark:text-indigo-100">Mis Asistencias</span>
            </a>
            
            <a href="{{ route('actas.index') }}" 
               class="flex flex-col items-center justify-center p-4 bg-green-50 dark:bg-green-900 hover:bg-green-100 dark:hover:bg-green-800 rounded-lg border border-green-200 dark:border-green-700 transition">
                <svg class="w-8 h-8 text-green-600 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="text-sm font-medium text-green-900 dark:text-green-100">Ver Actas</span>
            </a>
            
            <a href="{{ route('documentos.index') }}" 
               class="flex flex-col items-center justify-center p-4 bg-purple-50 dark:bg-purple-900 hover:bg-purple-100 dark:hover:bg-purple-800 rounded-lg border border-purple-200 dark:border-purple-700 transition">
                <svg class="w-8 h-8 text-purple-600 dark:text-purple-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                </svg>
                <span class="text-sm font-medium text-purple-900 dark:text-purple-100">Ver Documentos</span>
            </a>
            
            <a href="{{ route('reuniones.index') }}" 
               class="flex flex-col items-center justify-center p-4 bg-blue-50 dark:bg-blue-900 hover:bg-blue-100 dark:hover:bg-blue-800 rounded-lg border border-blue-200 dark:border-blue-700 transition">
                <svg class="w-8 h-8 text-blue-600 dark:text-blue-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm font-medium text-blue-900 dark:text-blue-100">Ver Reuniones</span>
            </a>
        </div>
    </div>
</div>

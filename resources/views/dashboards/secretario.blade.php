{{-- Dashboard para Secretarios --}}

{{-- Grid de Estadísticas --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    {{-- Reuniones --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
        <div class="p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Reuniones</h3>
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalReuniones }}</div>
            <div class="mt-2 flex gap-2 text-xs">
                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full">Programadas: {{ $reunionesProgramadas }}</span>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full">Finalizadas: {{ $reunionesFinalizadas }}</span>
            </div>
        </div>
    </div>

    {{-- Actas --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
        <div class="p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Actas</h3>
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalActas }}</div>
            <div class="mt-2 flex gap-2 text-xs">
                <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full">Borradores: {{ $actasBorradores }}</span>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full">Aprobadas: {{ $actasAprobadas }}</span>
            </div>
        </div>
    </div>

    {{-- Documentos --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-purple-500">
        <div class="p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Documentos</h3>
                <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                </svg>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalDocumentos }}</div>
            <div class="mt-2 flex flex-wrap gap-1 text-xs">
                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full">Currículos: {{ $documentosCurriculos }}</span>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full">Resoluc.: {{ $documentosResoluciones }}</span>
                <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full">Otros: {{ $documentosOtros }}</span>
            </div>
        </div>
    </div>

    {{-- Miembros --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-gray-500">
        <div class="p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">Miembros</h3>
                <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $miembrosActivos + $miembrosInactivos }}</div>
            <div class="mt-2 flex gap-2 text-xs">
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full">Activos: {{ $miembrosActivos }}</span>
                @if($miembrosInactivos > 0)
                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full">Inactivos: {{ $miembrosInactivos }}</span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Acciones Pendientes --}}
@if($reunionesSinActa->count() > 0 || $actasEnBorrador->count() > 0)
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Acciones Pendientes</h3>
        
        @if($reunionesSinActa->count() > 0)
            <div class="bg-yellow-50 dark:bg-yellow-900 border-l-4 border-yellow-400 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                            {{ $reunionesSinActa->count() }} reunión(es) finalizada(s) sin acta
                        </p>
                        <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($reunionesSinActa->take(3) as $reunion)
                                    <li>
                                        {{ $reunion->titulo }} - {{ $reunion->fecha_hora->format('d/m/Y') }}
                                        <a href="{{ route('actas.create', ['reunion_id' => $reunion->id]) }}" 
                                           class="ml-2 text-yellow-900 dark:text-yellow-100 font-semibold hover:underline">
                                            Crear acta →
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($actasEnBorrador->count() > 0)
            <div class="bg-blue-50 dark:bg-blue-900 border-l-4 border-blue-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"/>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-blue-800 dark:text-blue-200">
                            {{ $actasEnBorrador->count() }} acta(s) en borrador pendiente(s) de aprobación
                        </p>
                        <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($actasEnBorrador->take(3) as $acta)
                                    <li>
                                        {{ $acta->codigo_acta }} - {{ $acta->reunion->titulo }}
                                        <a href="{{ route('actas.show', $acta) }}" 
                                           class="ml-2 text-blue-900 dark:text-blue-100 font-semibold hover:underline">
                                            Ver acta →
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endif

{{-- Grid de 2 Columnas: Próximas Reuniones + Documentos Recientes --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Próximas Reuniones --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Próximas Reuniones</h3>
            @if($proximasReuniones->count() > 0)
                <div class="space-y-3">
                    @foreach($proximasReuniones as $reunion)
                        <div class="border-l-4 border-blue-500 pl-4 py-2">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ $reunion->titulo }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        📅 {{ $reunion->fecha_hora->format('d/m/Y H:i') }} • {{ $reunion->lugar }}
                                    </p>
                                </div>
                                <a href="{{ route('reuniones.show', $reunion) }}" 
                                   class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                    Ver →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <a href="{{ route('reuniones.index') }}" 
                       class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                        Ver todas las reuniones →
                    </a>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">No hay reuniones programadas</p>
            @endif
        </div>
    </div>

    {{-- Documentos Recientes --}}
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Documentos Recientes</h3>
            @if($documentosRecientes->count() > 0)
                <div class="space-y-3">
                    @foreach($documentosRecientes as $documento)
                        <div class="border-l-4 border-purple-500 pl-4 py-2">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ $documento->titulo }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        @if($documento->categoria === 'curriculo')
                                            <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded text-xs">Currículo</span>
                                        @elseif($documento->categoria === 'resolucion')
                                            <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs">Resolución</span>
                                        @else
                                            <span class="px-2 py-0.5 bg-gray-100 text-gray-800 rounded text-xs">Otro</span>
                                        @endif
                                        • {{ $documento->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <a href="{{ route('documentos.show', $documento) }}" 
                                   class="text-purple-600 hover:text-purple-900 text-sm font-medium">
                                    Ver →
                                </a>
                            </div>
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
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">No hay documentos</p>
            @endif
        </div>
    </div>
</div>

{{-- Accesos Rápidos --}}
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Accesos Rápidos</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('reuniones.create') }}" 
               class="flex flex-col items-center justify-center p-4 bg-blue-50 dark:bg-blue-900 hover:bg-blue-100 dark:hover:bg-blue-800 rounded-lg border border-blue-200 dark:border-blue-700 transition">
                <svg class="w-8 h-8 text-blue-600 dark:text-blue-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="text-sm font-medium text-blue-900 dark:text-blue-100">Nueva Reunión</span>
            </a>
            
            <a href="{{ route('documentos.create') }}" 
               class="flex flex-col items-center justify-center p-4 bg-purple-50 dark:bg-purple-900 hover:bg-purple-100 dark:hover:bg-purple-800 rounded-lg border border-purple-200 dark:border-purple-700 transition">
                <svg class="w-8 h-8 text-purple-600 dark:text-purple-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <span class="text-sm font-medium text-purple-900 dark:text-purple-100">Subir Documento</span>
            </a>
            
            <a href="{{ route('actas.index') }}" 
               class="flex flex-col items-center justify-center p-4 bg-green-50 dark:bg-green-900 hover:bg-green-100 dark:hover:bg-green-800 rounded-lg border border-green-200 dark:border-green-700 transition">
                <svg class="w-8 h-8 text-green-600 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="text-sm font-medium text-green-900 dark:text-green-100">Ver Actas</span>
            </a>
            
            <a href="{{ route('reuniones.index') }}" 
               class="flex flex-col items-center justify-center p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-lg border border-gray-200 dark:border-gray-600 transition">
                <svg class="w-8 h-8 text-gray-600 dark:text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Ver Reuniones</span>
            </a>
        </div>
    </div>
</div>

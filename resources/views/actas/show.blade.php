<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalle del Acta') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('actas.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                    ← Volver al Listado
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

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Contenido Principal -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Información del Acta -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 font-mono">
                                        {{ $acta->codigo_acta }}
                                    </h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Creada el {{ $acta->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    {{ $acta->estado_acta === 'aprobada' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($acta->estado_acta) }}
                                </span>
                            </div>

                            @if($acta->estaAprobada())
                                <div class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg p-4 mb-4">
                                    <div class="flex">
                                        <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-green-800 dark:text-green-200">
                                                Acta Aprobada
                                            </h3>
                                            <div class="mt-2 text-sm text-green-700 dark:text-green-300">
                                                <p>Aprobada por: <strong>{{ $acta->aprobador?->name ?? 'No especificado' }}</strong></p>
                                                <p>Fecha de aprobación: <strong>{{ $acta->fecha_aprobacion?->format('d/m/Y H:i') ?? 'No especificada' }}</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Información de la Reunión -->
                            <div class="mb-6">
                                <h4 class="text-lg font-semibold mb-3">Reunión Asociada</h4>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                    <dl class="grid grid-cols-1 gap-3">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Título</dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                                <a href="{{ route('reuniones.show', $acta->reunion) }}" 
                                                   class="text-blue-600 hover:text-blue-800">
                                                    {{ $acta->reunion->titulo }}
                                                </a>
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Fecha y Hora</dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                                {{ $acta->reunion->fecha_hora->format('d/m/Y H:i') }}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Lugar</dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                                {{ $acta->reunion->lugar }}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Creada por</dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                                {{ $acta->reunion->creador->name }}
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>

                            <!-- Archivo Adjunto -->
                            @if($acta->ruta_archivo)
                                <div class="mb-6">
                                    <h4 class="text-lg font-semibold mb-3">Archivo Adjunto</h4>
                                    <div class="flex items-center gap-2">
                                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <a href="{{ Storage::url($acta->ruta_archivo) }}" 
                                           target="_blank"
                                           class="text-blue-600 hover:text-blue-800">
                                            Ver archivo adjunto
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <!-- Contenido del Acta -->
                            <div>
                                <h4 class="text-lg font-semibold mb-3">Contenido del Acta</h4>
                                <div class="prose max-w-none dark:prose-invert bg-gray-50 dark:bg-gray-700 p-6 rounded-lg">
                                    {!! $acta->contenido !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar: Acciones -->
                <div class="space-y-6">
                    <!-- Acciones -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Acciones</h3>
                            
                            <div class="space-y-2">
                                <!-- Descargar PDF -->
                                <a href="{{ route('actas.download', $acta) }}" 
                                   class="block w-full text-center bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    📄 Descargar PDF
                                </a>

                                @can('update', $acta)
                                    <!-- Editar -->
                                    <a href="{{ route('actas.edit', $acta) }}" 
                                       class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                                        ✏️ Editar Acta
                                    </a>
                                @endcan

                                @can('approve', $acta)
                                    <!-- Aprobar -->
                                    <form method="POST" 
                                          action="{{ route('actas.approve', $acta) }}"
                                          onsubmit="return confirm('¿Está seguro de aprobar esta acta? Una vez aprobada no podrá ser modificada.');">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-sm">
                                            ✓ Aprobar Acta
                                        </button>
                                    </form>
                                @endcan

                                @can('delete', $acta)
                                    <!-- Eliminar -->
                                    <form method="POST" 
                                          action="{{ route('actas.destroy', $acta) }}"
                                          onsubmit="return confirm('¿Está seguro de eliminar esta acta? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                                            🗑️ Eliminar Acta
                                        </button>
                                    </form>
                                @endcan

                                <!-- Ver Reunión -->
                                <a href="{{ route('reuniones.show', $acta->reunion) }}" 
                                   class="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow text-sm">
                                    Ver Reunión
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

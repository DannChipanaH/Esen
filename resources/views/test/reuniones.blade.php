<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reuniones de Prueba - ESEN</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">📅 Reuniones del Comité</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($reuniones as $reunion)
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl font-semibold">{{ $reunion->titulo }}</h2>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                        {{ $reunion->estado === 'finalizada' ? 'bg-green-100 text-green-800' : 
                           ($reunion->estado === 'programada' ? 'bg-blue-100 text-blue-800' : 
                           ($reunion->estado === 'en_curso' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                        {{ ucfirst($reunion->estado) }}
                    </span>
                </div>
                
                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <p><strong>📆 Fecha:</strong> {{ $reunion->fecha_hora->format('d/m/Y H:i') }}</p>
                    <p><strong>📍 Lugar:</strong> {{ $reunion->lugar ?? 'No especificado' }}</p>
                    <p><strong>👤 Creada por:</strong> {{ $reunion->creador->name }}</p>
                    <p><strong>✅ Asistencias:</strong> {{ $reunion->asistencias_count }} registros</p>
                    @if($reunion->acta)
                    <p><strong>📄 Acta:</strong> 
                        <span class="px-2 py-1 text-xs rounded-full 
                            {{ $reunion->acta->estado_acta === 'aprobada' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $reunion->acta->codigo_acta }} ({{ ucfirst($reunion->acta->estado_acta) }})
                        </span>
                    </p>
                    @endif
                </div>
                
                @if($reunion->agenda)
                <div class="mt-4 pt-4 border-t">
                    <p class="text-sm font-medium text-gray-700 mb-2">Agenda:</p>
                    <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($reunion->agenda, 150) }}</p>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            <a href="{{ route('test.usuarios') }}" class="text-blue-600 hover:underline">← Ver Usuarios</a>
        </div>
    </div>
</body>
</html>


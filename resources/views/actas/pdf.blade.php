<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $acta->codigo_acta }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #1e40af;
            font-size: 24px;
            margin: 0;
        }
        .header .subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-top: 5px;
        }
        .codigo-acta {
            background-color: #dbeafe;
            border-left: 4px solid #2563eb;
            padding: 15px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
        }
        .info-section {
            background-color: #f3f4f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .info-section h2 {
            color: #1f2937;
            font-size: 16px;
            margin-top: 0;
            margin-bottom: 10px;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 5px;
        }
        .info-row {
            margin: 8px 0;
        }
        .info-label {
            font-weight: bold;
            color: #4b5563;
            display: inline-block;
            width: 150px;
        }
        .info-value {
            color: #1f2937;
        }
        .content-section {
            margin-top: 30px;
            padding: 20px;
            border: 1px solid #e5e7eb;
            background-color: #ffffff;
        }
        .content-section h2 {
            color: #1f2937;
            font-size: 16px;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 5px;
        }
        .estado-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .estado-aprobada {
            background-color: #d1fae5;
            color: #065f46;
        }
        .estado-borrador {
            background-color: #f3f4f6;
            color: #374151;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
        }
        .aprobacion-info {
            background-color: #d1fae5;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 20px 0;
        }
        .aprobacion-info strong {
            color: #065f46;
        }
        .info-container {
            display: table;
            width: 100%;
            margin: 15px 0;
        }
        .info-column {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding-right: 2%;
        }
        .info-column:last-child {
            padding-right: 0;
            padding-left: 2%;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Escuela Profesional de Enfermería - ESEN</h1>
        <div class="subtitle">Sistema de Gestión del Comité Académico</div>
    </div>

    <!-- Código de Acta -->
    <div class="codigo-acta">
        {{ $acta->codigo_acta }}
        <span class="estado-badge {{ $acta->estado_acta === 'aprobada' ? 'estado-aprobada' : 'estado-borrador' }}">
            {{ ucfirst($acta->estado_acta) }}
        </span>
    </div>

    <!-- Información en Dos Columnas -->
    <div class="info-container">
        <!-- Columna Izquierda: Información de la Reunión -->
        <div class="info-column">
            <div class="info-section">
                <h2>Información de la Reunión</h2>
                <div class="info-row">
                    <span class="info-label">Título:</span>
                    <span class="info-value">{{ $acta->reunion->titulo }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Fecha y Hora:</span>
                    <span class="info-value">{{ $acta->reunion->fecha_hora->format('d/m/Y H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Lugar:</span>
                    <span class="info-value">{{ $acta->reunion->lugar }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Estado:</span>
                    <span class="info-value">{{ ucfirst($acta->reunion->estado) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Creada por:</span>
                    <span class="info-value">{{ $acta->reunion->creador->name }}</span>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Información del Acta -->
        <div class="info-column">
            <div class="info-section">
                <h2>Información del Acta</h2>
                <div class="info-row">
                    <span class="info-label">Fecha de Creación:</span>
                    <span class="info-value">{{ $acta->created_at->format('d/m/Y H:i') }}</span>
                </div>
                @if($acta->estaAprobada())
                    <div class="aprobacion-info">
                        <div class="info-row">
                            <span class="info-label">Aprobada por:</span>
                            <span class="info-value"><strong>{{ $acta->aprobador?->name ?? 'No especificado' }}</strong></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Fecha de Aprobación:</span>
                            <span class="info-value"><strong>{{ $acta->fecha_aprobacion?->format('d/m/Y H:i') ?? 'No especificada' }}</strong></span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Contenido del Acta -->
    <div class="content-section">
        <h2>Contenido del Acta</h2>
        <div>
            {!! $acta->contenido !!}
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Documento generado el {{ now()->format('d/m/Y H:i') }}</p>
        <p>Sistema de Gestión del Comité Académico - ESEN</p>
    </div>
</body>
</html>

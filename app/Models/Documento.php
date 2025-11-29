<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    use HasFactory;

    protected $table = 'documentos';

    protected $fillable = [
        'user_id',
        'titulo',
        'descripcion',
        'ruta_archivo',
        'tipo_archivo',
        'categoria',
        'fecha_documento',
        'nombre_archivo_original',
        'tamaño_archivo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_documento' => 'date',
            'tamaño_archivo' => 'integer',
        ];
    }

    /**
     * Relaciones
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Métodos de verificación
     */
    public function esCurriculo(): bool
    {
        return $this->categoria === 'curriculo';
    }

    public function esResolucion(): bool
    {
        return $this->categoria === 'resolucion';
    }

    public function esOtro(): bool
    {
        return $this->categoria === 'otro';
    }

    /**
     * Obtener tamaño formateado del archivo
     */
    public function getTamañoFormateadoAttribute(): string
    {
        if (!$this->tamaño_archivo) {
            return 'N/A';
        }

        $bytes = $this->tamaño_archivo;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Scopes
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopeCurriculos($query)
    {
        return $query->where('categoria', 'curriculo');
    }

    public function scopeResoluciones($query)
    {
        return $query->where('categoria', 'resolucion');
    }

    public function scopePorFecha($query, $fecha)
    {
        return $query->whereDate('fecha_documento', $fecha);
    }

    public function scopePorRangoFecha($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_documento', [$fechaInicio, $fechaFin]);
    }

    public function scopePorTitulo($query, $titulo)
    {
        return $query->where('titulo', 'like', "%{$titulo}%");
    }

    public function scopeRecientes($query, $limite = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limite);
    }
}

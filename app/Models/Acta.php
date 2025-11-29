<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Acta extends Model
{
    use HasFactory;

    protected $table = 'actas';

    protected $fillable = [
        'reunion_id',
        'codigo_acta',
        'contenido',
        'ruta_archivo',
        'estado_acta',
        'fecha_aprobacion',
        'aprobada_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_aprobacion' => 'datetime',
        ];
    }

    /**
     * Relaciones
     */
    public function reunion(): BelongsTo
    {
        return $this->belongsTo(Reunion::class);
    }

    public function aprobador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprobada_por');
    }

    /**
     * Métodos de verificación de estado
     */
    public function estaEnBorrador(): bool
    {
        return $this->estado_acta === 'borrador';
    }

    public function estaAprobada(): bool
    {
        return $this->estado_acta === 'aprobada';
    }

    public function puedeEditarse(): bool
    {
        return $this->estaEnBorrador();
    }

    public function tieneArchivo(): bool
    {
        return !empty($this->ruta_archivo);
    }

    /**
     * Scopes
     */
    public function scopeBorradores($query)
    {
        return $query->where('estado_acta', 'borrador');
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado_acta', 'aprobada');
    }

    public function scopePorCodigo($query, $codigo)
    {
        return $query->where('codigo_acta', $codigo);
    }

    /**
     * Generar código de acta automático
     * Formato: ACTA-YYYY-NNN
     */
    public static function generarCodigoActa(): string
    {
        $ano = date('Y');
        $ultimoActa = self::whereYear('created_at', $ano)
            ->orderBy('id', 'desc')
            ->first();

        $numero = $ultimoActa ? ((int) substr($ultimoActa->codigo_acta, -3)) + 1 : 1;

        return sprintf('ACTA-%s-%03d', $ano, $numero);
    }
}

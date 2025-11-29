<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reunion extends Model
{
    use HasFactory;

    protected $table = 'reuniones';

    protected $fillable = [
        'titulo',
        'fecha_hora',
        'lugar',
        'agenda',
        'estado',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
        ];
    }

    /**
     * Relaciones
     */
    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function acta(): HasOne
    {
        return $this->hasOne(Acta::class);
    }

    /**
     * Métodos de verificación de estado
     */
    public function estaProgramada(): bool
    {
        return $this->estado === 'programada';
    }

    public function estaEnCurso(): bool
    {
        return $this->estado === 'en_curso';
    }

    public function estaFinalizada(): bool
    {
        return $this->estado === 'finalizada';
    }

    public function estaCancelada(): bool
    {
        return $this->estado === 'cancelada';
    }

    public function tieneActa(): bool
    {
        return $this->acta !== null;
    }

    public function tieneActaAprobada(): bool
    {
        return $this->acta && $this->acta->estado_acta === 'aprobada';
    }

    public function puedeEditarse(): bool
    {
        return !$this->tieneActaAprobada();
    }

    /**
     * Scopes
     */
    public function scopeProgramadas($query)
    {
        return $query->where('estado', 'programada');
    }

    public function scopeFinalizadas($query)
    {
        return $query->where('estado', 'finalizada');
    }

    public function scopePorFecha($query, $fecha)
    {
        return $query->whereDate('fecha_hora', $fecha);
    }

    public function scopePorRangoFecha($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_hora', [$fechaInicio, $fechaFin]);
    }

    public function scopeOrdenadasPorFecha($query, $orden = 'desc')
    {
        return $query->orderBy('fecha_hora', $orden);
    }
}

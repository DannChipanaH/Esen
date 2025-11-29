<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'user_id',
        'reunion_id',
        'estado',
        'hora_marcado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'hora_marcado' => 'datetime',
        ];
    }

    /**
     * Relaciones
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reunion(): BelongsTo
    {
        return $this->belongsTo(Reunion::class);
    }

    /**
     * Métodos de verificación de estado
     */
    public function estaPresente(): bool
    {
        return $this->estado === 'presente';
    }

    public function tieneFalta(): bool
    {
        return $this->estado === 'falta';
    }

    public function tieneLicencia(): bool
    {
        return $this->estado === 'licencia';
    }

    /**
     * Scopes
     */
    public function scopePresentes($query)
    {
        return $query->where('estado', 'presente');
    }

    public function scopeFaltas($query)
    {
        return $query->where('estado', 'falta');
    }

    public function scopeLicencias($query)
    {
        return $query->where('estado', 'licencia');
    }

    public function scopePorReunion($query, $reunionId)
    {
        return $query->where('reunion_id', $reunionId);
    }

    public function scopePorUsuario($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}

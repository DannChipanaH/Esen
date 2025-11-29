<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    /**
     * Relaciones
     */
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function reunionesCreadas()
    {
        return $this->hasMany(Reunion::class, 'created_by');
    }

    /**
     * Métodos de verificación de roles
     */
    public function isAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function isSecretario(): bool
    {
        // Admin también tiene permisos de secretario
        return $this->rol === 'secretario' || $this->rol === 'admin';
    }

    public function isMiembro(): bool
    {
        return $this->rol === 'miembro';
    }

    public function isActivo(): bool
    {
        return $this->activo === true;
    }

    /**
     * Scopes
     */
    public function scopeSecretarios($query)
    {
        return $query->where('rol', 'secretario');
    }

    public function scopeMiembros($query)
    {
        return $query->where('rol', 'miembro');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}

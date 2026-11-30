<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Support\Roles;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable // implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    /** Perfil de trabajador de este usuario (si eligió ese rol). */
    public function perfilTrabajador(): HasOne
    {
        return $this->hasOne(PerfilTrabajador::class, 'id_user');
    }

    /** Perfil de empleador de este usuario (si eligió ese rol). */
    public function perfilEmpleador(): HasOne
    {
        return $this->hasOne(PerfilEmpleador::class, 'id_user');
    }

    /** Rol de HanndyJob del usuario ('trabajador', 'empleador') o null si aún no eligió. */
    public function rolHanndy(): ?string
    {
        return $this->getRoleNames()->first(fn ($rol) => in_array($rol, Roles::TODOS));
    }

    /** Indica si ya completó el perfil que corresponde a su rol. */
    public function tienePerfil(): bool
    {
        return match ($this->rolHanndy()) {
            Roles::TRABAJADOR => $this->perfilTrabajador()->exists(),
            Roles::EMPLEADOR => $this->perfilEmpleador()->exists(),
            default => false,
        };
    }
}

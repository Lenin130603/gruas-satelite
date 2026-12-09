<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser; // <-- IMPORTANTE: Añadir esta línea
use Filament\Panel; // <-- IMPORTANTE: Añadir esta línea
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// AÑADIR "implements FilamentUser" AQUÍ
class User extends Authenticatable implements FilamentUser 
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    // AÑADIR ESTE MÉTODO AL FINAL DE LA CLASE
    public function canAccessPanel(Panel $panel): bool
    {
        // Le damos acceso total a cualquiera que intente entrar (o puedes restringirlo por correo)
        return true; 
        
        // Si quieres restringirlo SOLO a ciertos correos, usa esto en su lugar:
        // return $this->email === 'admin@gruassatelite.com' || $this->email === 'frank@gruassatelite.com';
    }

    /**
     * Verifica si el usuario es administrador.
     */
    public function esAdmin(): bool
    {
        // Le damos acceso a los correos que definimos como administradores
        return in_array($this->email, [
            'admin@gruassatelite.com',
            'frank@gruassatelite.com',
        ]);
    }

}
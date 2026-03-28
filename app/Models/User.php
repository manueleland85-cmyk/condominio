<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'studio_name',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function condominiums(): HasMany
    {
        return $this->hasMany(Condominium::class, 'admin_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'admin_modifica';
    }

    public function isElectrician(): bool
    {
        return $this->role === 'elettricista';
    }

    public function isFieldOperator(): bool
    {
        return in_array($this->role, ['admin_modifica', 'elettricista'], true);
    }

    public function isCondominiumUser(): bool
    {
        return $this->role === 'condominio';
    }
}

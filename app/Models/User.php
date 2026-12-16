<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * Sensitive fields (failed_attempts, locked_until, role_id on
     * updates from forms) are intentionally left out.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'active',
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
            'active' => 'boolean',
            'failed_attempts' => 'integer',
            'locked_until' => 'datetime',
        ];
    }

    /**
     * The role this user belongs to.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function scopeBuscar($query, string $buscar)
    {
        $buscar = trim($buscar);

        if ($buscar === '') {
            return $query;
        }

        $patron = '%'.addcslashes($buscar, '%_\\').'%';

        return $query->where(function ($q) use ($patron) {
            $q->where('name', 'like', $patron)->orWhere('email', 'like', $patron);
        });
    }

    public function tieneRol(string $rol): bool
    {
        return $this->role?->name === $rol;
    }
}

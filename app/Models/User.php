<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
    // Relasi ke Lansia
    public function lansias()
    {
    return $this->hasMany(Lansia::class);
    }

    // Relasi ke Role (pivot)
    public function roles()
    {
    return $this->belongsToMany(Role::class, 'model_has_roles', 'model_id', 'role_id');
    }

// Relasi ke Permission (pivot)
    public function permissions()
    {
    return $this->belongsToMany(Permission::class, 'model_has_permissions', 'model_id', 'permission_id');
    }   
}

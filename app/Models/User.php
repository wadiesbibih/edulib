<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $role
 * @property string|null $division
 * @property int|null $year
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'division',
        'year',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'year'              => 'integer',
    ];

    public function isDirector(): bool
    {
        return $this->role === 'director';
    }

    public function isTrainee(): bool
    {
        return $this->role === 'trainee';
    }

    public function getDivisionAttribute(?string $value): ?string
    {
        return $value;
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function loginEvents()
    {
        return $this->hasMany(LoginEvent::class);
    }
}

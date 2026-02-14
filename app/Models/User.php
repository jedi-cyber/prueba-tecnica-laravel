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
        'user_id', 'cedula', 'name', 'email', 'password', 'celular', 'fecha_nacimiento', 'city_id', 'is_admin',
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

    // Relación: un usuario pertenece a una ciudad
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    // Relación: un usuario tiene muchos emails
    public function emails()
    {
        return $this->hasMany(Email::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date', // Para usar Carbon y calcular edad
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

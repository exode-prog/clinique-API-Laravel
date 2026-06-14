<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // 4. Attributs fillable (champs autorisés à la création/modification)
    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'numero',
        'role',
        'password',
    ];

    // 5. Attributs hidden (champs cachés dans les réponses JSON)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}

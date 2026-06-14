<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Medecin extends Model
{
    use HasFactory;

    // 4. Attributs fillable
    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'numero',
        'specialite',
    ];

    // 3. Définition des relations
    // Un médecin peut avoir plusieurs consultations (One To Many)
    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}

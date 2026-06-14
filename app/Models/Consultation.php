<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consultation extends Model
{
    use HasFactory;

    // 4. Attributs fillable
    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date_consultation',
        'motif',
        'diagnostic',
        'observation',
    ];

    // 3. Définition des relations
    // Une consultation appartient à un patient (Many To One)
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Une consultation appartient à un médecin (Many To One)
    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}

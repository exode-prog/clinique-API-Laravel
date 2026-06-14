<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'prenom'         => $this->prenom,
            'nom'            => $this->nom,
            'nom_complet'    => $this->prenom . ' ' . $this->nom,
            'email'          => $this->email,
            'numero'         => $this->numero,
            'adresse'        => $this->adresse,
            'photo'          => $this->photo
                                ? Storage::url($this->photo)
                                : null,
            'sexe'           => $this->sexe,
            'date_naissance' => $this->date_naissance,
            'created_at'     => $this->created_at->format('d/m/Y H:i'),
        ];
    }
}

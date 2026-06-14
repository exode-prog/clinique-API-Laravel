<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedecinResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'prenom'     => $this->prenom,
            'nom'        => $this->nom,
            'nom_complet'=> $this->prenom . ' ' . $this->nom,
            'email'      => $this->email,
            'numero'     => $this->numero,
            'specialite' => $this->specialite,
            'created_at' => $this->created_at->format('d/m/Y H:i'),
        ];
    }
}

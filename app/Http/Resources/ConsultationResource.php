<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConsultationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'date_consultation' => $this->date_consultation,
            'motif'             => $this->motif,
            'diagnostic'        => $this->diagnostic,
            'observation'       => $this->observation,
            'patient'           => new PatientResource($this->whenLoaded('patient')),
            'medecin'           => new MedecinResource($this->whenLoaded('medecin')),
            'created_at'        => $this->created_at->format('d/m/Y H:i'),
        ];
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConsultationResource;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    // Lister toutes les consultations
    public function index()
    {
        $consultations = Consultation::with(['patient', 'medecin'])->get();
        return response()->json([
            'status'  => 'success',
            'message' => 'Liste des consultations',
            'data'    => ConsultationResource::collection($consultations),
        ], 200);
    }

    // Créer une consultation
    public function store(Request $request)
    {
        $request->validate([
            'patient_id'        => 'required|exists:patients,id',
            'medecin_id'        => 'required|exists:medecins,id',
            'date_consultation' => 'required|date',
            'motif'             => 'required|string',
            'diagnostic'        => 'nullable|string',
            'observation'       => 'nullable|string',
        ]);

        $consultation = Consultation::create($request->all());
        $consultation->load(['patient', 'medecin']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Consultation créée avec succès',
            'data'    => new ConsultationResource($consultation),
        ], 201);
    }

    // Afficher une consultation
    public function show($id)
    {
        $consultation = Consultation::with(['patient', 'medecin'])->find($id);

        if (!$consultation) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Consultation non trouvée',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Consultation trouvée',
            'data'    => new ConsultationResource($consultation),
        ], 200);
    }

    // Modifier une consultation
    public function update(Request $request, $id)
    {
        $consultation = Consultation::find($id);

        if (!$consultation) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Consultation non trouvée',
            ], 404);
        }

        $request->validate([
            'patient_id'        => 'sometimes|exists:patients,id',
            'medecin_id'        => 'sometimes|exists:medecins,id',
            'date_consultation' => 'sometimes|date',
            'motif'             => 'sometimes|string',
            'diagnostic'        => 'nullable|string',
            'observation'       => 'nullable|string',
        ]);

        $consultation->update($request->all());
        $consultation->load(['patient', 'medecin']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Consultation modifiée avec succès',
            'data'    => new ConsultationResource($consultation),
        ], 200);
    }

    // Supprimer une consultation
    public function destroy($id)
    {
        $consultation = Consultation::find($id);

        if (!$consultation) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Consultation non trouvée',
            ], 404);
        }

        $consultation->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Consultation supprimée avec succès',
        ], 200);
    }

    // Historique des consultations d'un patient
    public function historique($patient_id)
    {
        $consultations = Consultation::with(['patient', 'medecin'])
            ->where('patient_id', $patient_id)
            ->orderBy('date_consultation', 'desc')
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Historique des consultations du patient',
            'data'    => ConsultationResource::collection($consultations),
        ], 200);
    }
}

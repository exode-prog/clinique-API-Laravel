<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    // Lister tous les patients
    public function index()
    {
        $patients = Patient::all();
        return response()->json([
            'status'  => 'success',
            'message' => 'Liste des patients',
            'data'    => PatientResource::collection($patients),
        ], 200);
    }

    // Créer un patient
    public function store(Request $request)
    {
        $request->validate([
            'prenom'         => 'required|string|max:255',
            'nom'            => 'required|string|max:255',
            'email'          => 'nullable|email',
            'numero'         => 'nullable|string|max:20',
            'adresse'        => 'nullable|string',
            'sexe'           => 'required|in:masculin,feminin',
            'date_naissance' => 'required|date',
            'photo'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Gérer l'upload de la photo
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('patients', 'public');
            $data['photo'] = $path;
        }

        $patient = Patient::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Patient créé avec succès',
            'data'    => new PatientResource($patient),
        ], 201);
    }

    // Afficher un patient
    public function show($id)
    {
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Patient non trouvé',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Patient trouvé',
            'data'    => new PatientResource($patient),
        ], 200);
    }

    // Modifier un patient
    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Patient non trouvé',
            ], 404);
        }

        $request->validate([
            'prenom'         => 'sometimes|string|max:255',
            'nom'            => 'sometimes|string|max:255',
            'email'          => 'nullable|email',
            'numero'         => 'nullable|string|max:20',
            'adresse'        => 'nullable|string',
            'sexe'           => 'sometimes|in:masculin,feminin',
            'date_naissance' => 'sometimes|date',
            'photo'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Gérer l'upload de la nouvelle photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($patient->photo) {
                Storage::disk('public')->delete($patient->photo);
            }
            $path = $request->file('photo')->store('patients', 'public');
            $data['photo'] = $path;
        }

        $patient->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Patient modifié avec succès',
            'data'    => new PatientResource($patient),
        ], 200);
    }

    // Supprimer un patient
    public function destroy($id)
    {
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Patient non trouvé',
            ], 404);
        }

        // Supprimer la photo si elle existe
        if ($patient->photo) {
            Storage::disk('public')->delete($patient->photo);
        }

        $patient->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Patient supprimé avec succès',
        ], 200);
    }

    // Rechercher un patient
    public function search(Request $request)
    {
        $query = $request->get('query');

        $patients = Patient::where('nom', 'LIKE', "%{$query}%")
            ->orWhere('prenom', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%")
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Résultats de la recherche',
            'data'    => PatientResource::collection($patients),
        ], 200);
    }
}

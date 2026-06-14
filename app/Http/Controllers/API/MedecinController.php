<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedecinResource;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    // Lister tous les médecins
    public function index()
    {
        $medecins = Medecin::all();
        return response()->json([
            'status'  => 'success',
            'message' => 'Liste des médecins',
            'data'    => MedecinResource::collection($medecins),
        ], 200);
    }

    // Créer un médecin
    public function store(Request $request)
    {
        $request->validate([
            'prenom'     => 'required|string|max:255',
            'nom'        => 'required|string|max:255',
            'email'      => 'required|email|unique:medecins',
            'numero'     => 'nullable|string|max:20',
            'specialite' => 'required|string|max:255',
        ]);

        $medecin = Medecin::create($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Médecin créé avec succès',
            'data'    => new MedecinResource($medecin),
        ], 201);
    }

    // Afficher un médecin
    public function show($id)
    {
        $medecin = Medecin::find($id);

        if (!$medecin) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Médecin non trouvé',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Médecin trouvé',
            'data'    => new MedecinResource($medecin),
        ], 200);
    }

    // Modifier un médecin
    public function update(Request $request, $id)
    {
        $medecin = Medecin::find($id);

        if (!$medecin) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Médecin non trouvé',
            ], 404);
        }

        $request->validate([
            'prenom'     => 'sometimes|string|max:255',
            'nom'        => 'sometimes|string|max:255',
            'email'      => 'nullable|email|unique:medecins,email,'.$id,
            'numero'     => 'nullable|string|max:20',
            'specialite' => 'sometimes|string|max:255',
        ]);

        $medecin->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Médecin modifié avec succès',
            'data'    => new MedecinResource($medecin),
        ], 200);
    }

    // Supprimer un médecin
    public function destroy($id)
    {
        $medecin = Medecin::find($id);

        if (!$medecin) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Médecin non trouvé',
            ], 404);
        }

        $medecin->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Médecin supprimé avec succès',
        ], 200);
    }
}

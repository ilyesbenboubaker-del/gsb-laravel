<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RapportVisite;
use App\Services\RapportService;
use Illuminate\Http\Request;

class RapportApiController extends Controller
{
    public function index(Request $request)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new RapportService();
        $rapports = $service->getListRapports($visiteur->id_visiteur);
        return response()->json($rapports);
    }

    public function show(Request $request, $id_rapport)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new RapportService();
        $rapport = $service->getRapport($id_rapport);
        return response()->json($rapport);
    }

    public function praticiens(Request $request)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new RapportService();
        return response()->json($service->getListPraticiens());
    }

    public function store(Request $request)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new RapportService();
        $rapport = new RapportVisite();
        $rapport->id_visiteur = $visiteur->id_visiteur;
        $rapport->id_praticien = $request->input('id_praticien');
        $rapport->date_rapport = $request->input('date_rapport');
        $rapport->bilan = $request->input('bilan');
        $rapport->motif = $request->input('motif');
        $service->saveRapport($rapport);

        return response()->json(['success' => true, 'id_rapport' => $rapport->id_rapport]);
    }

    public function update(Request $request, $id_rapport)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new RapportService();
        $rapport = $service->getRapport($id_rapport);
        if (!$rapport) {
            return response()->json(['error' => 'Rapport non trouvé'], 404);
        }

        $rapport->id_praticien = $request->input('id_praticien');
        $rapport->date_rapport = $request->input('date_rapport');
        $rapport->bilan = $request->input('bilan');
        $rapport->motif = $request->input('motif');
        $service->saveRapport($rapport);

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, $id_rapport)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new RapportService();
        $service->deleteRapport($id_rapport);
        return response()->json(['success' => true]);
    }
}

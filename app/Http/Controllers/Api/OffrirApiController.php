<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OffrirService;
use Illuminate\Http\Request;

class OffrirApiController extends Controller
{
    public function index(Request $request, $id_rapport)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new OffrirService();
        return response()->json($service->getListOffrir($id_rapport));
    }

    public function medicaments(Request $request)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new OffrirService();
        return response()->json($service->getListMedicaments());
    }

    public function store(Request $request)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new OffrirService();
        $service->saveOffrir(
            $request->input('id_medicament'),
            $request->input('id_rapport'),
            $request->input('qte_offerte')
        );
        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, $id_rapport, $id_medicament)
    {
        $visiteur = AuthController::checkToken($request);
        if (!$visiteur) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $service = new OffrirService();
        $service->deleteOffrir($id_medicament, $id_rapport);
        return response()->json(['success' => true]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\OffrirService;
use App\Services\RapportService;
use Illuminate\Http\Request;

class OffrirController extends Controller
{
    public function listOffrir($id_rapport)
    {
        $service = new OffrirService();
        $rapportService = new RapportService();
        $offres = $service->getListOffrir($id_rapport);
        $rapport = $rapportService->getRapport($id_rapport);
        return view('listOffrir', compact('offres', 'rapport'));
    }

    public function addOffrir($id_rapport)
    {
        $service = new OffrirService();
        $medicaments = $service->getListMedicaments();
        $offrir = null;
        return view('formOffrir', compact('offrir', 'medicaments', 'id_rapport'));
    }

    public function editOffrir($id_rapport, $id_medicament)
    {
        $service = new OffrirService();
        $offrir = $service->getOffrir($id_medicament, $id_rapport);
        $medicaments = $service->getListMedicaments();
        return view('formOffrir', compact('offrir', 'medicaments', 'id_rapport'));
    }

    public function validOffrir(Request $request)
    {
        $service = new OffrirService();
        $id_rapport = $request->input('id_rapport');
        $id_medicament = $request->input('id_medicament');
        $qte_offerte = $request->input('qte_offerte');

        $service->saveOffrir($id_medicament, $id_rapport, $qte_offerte);
        return redirect('/listerOffrir/' . $id_rapport);
    }

    public function deleteOffrir($id_rapport, $id_medicament)
    {
        $service = new OffrirService();
        $service->deleteOffrir($id_medicament, $id_rapport);
        return redirect('/listerOffrir/' . $id_rapport);
    }
}

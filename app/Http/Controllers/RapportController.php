<?php

namespace App\Http\Controllers;

use App\Models\RapportVisite;
use App\Services\RapportService;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function listRapports()
    {
        $service = new RapportService();
        $id_visiteur = session('id_visiteur');
        $rapports = $service->getListRapports($id_visiteur);
        return view('listRapports', compact('rapports'));
    }

    public function addRapport()
    {
        $service = new RapportService();
        $praticiens = $service->getListPraticiens();
        $rapport = new RapportVisite();
        return view('formRapport', compact('rapport', 'praticiens'));
    }

    public function editRapport($id_rapport)
    {
        $service = new RapportService();
        $rapport = $service->getRapport($id_rapport);
        $praticiens = $service->getListPraticiens();
        return view('formRapport', compact('rapport', 'praticiens'));
    }

    public function validRapport(Request $request)
    {
        $service = new RapportService();
        $id_rapport = $request->input('id_rapport');

        if ($id_rapport) {
            $rapport = $service->getRapport($id_rapport);
        } else {
            $rapport = new RapportVisite();
            $rapport->id_visiteur = session('id_visiteur');
        }

        $rapport->id_praticien = $request->input('id_praticien');
        $rapport->date_rapport = $request->input('date_rapport');
        $rapport->bilan = $request->input('bilan');
        $rapport->motif = $request->input('motif');

        $service->saveRapport($rapport);
        return redirect('/listerRapports');
    }

    public function deleteRapport($id_rapport)
    {
        $service = new RapportService();
        $service->deleteRapport($id_rapport);
        return redirect('/listerRapports');
    }
}

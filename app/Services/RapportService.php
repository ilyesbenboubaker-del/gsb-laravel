<?php

namespace App\Services;

use App\Models\RapportVisite;
use App\Models\Praticien;
use Illuminate\Support\Facades\DB;

class RapportService
{
    public function getListRapports($id_visiteur)
    {
        $liste = DB::table('rapport_visite')
            ->join('praticien', 'rapport_visite.id_praticien', '=', 'praticien.id_praticien')
            ->where('rapport_visite.id_visiteur', '=', $id_visiteur)
            ->select(
                'rapport_visite.*',
                'praticien.nom_praticien',
                'praticien.prenom_praticien',
                'praticien.ville_praticien'
            )
            ->orderBy('rapport_visite.date_rapport', 'desc')
            ->get();
        return $liste;
    }

    public function getRapport($id_rapport)
    {
        return RapportVisite::query()
            ->where('id_rapport', '=', $id_rapport)
            ->first();
    }

    public function getListPraticiens()
    {
        return Praticien::query()
            ->orderBy('nom_praticien')
            ->get();
    }

    public function saveRapport(RapportVisite $rapport)
    {
        $rapport->save();
    }

    public function deleteRapport($id_rapport)
    {
        DB::table('offrir')->where('id_rapport', '=', $id_rapport)->delete();
        RapportVisite::query()->where('id_rapport', '=', $id_rapport)->delete();
    }
}

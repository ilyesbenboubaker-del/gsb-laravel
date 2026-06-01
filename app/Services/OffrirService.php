<?php

namespace App\Services;

use App\Models\Medicament;
use Illuminate\Support\Facades\DB;

class OffrirService
{
    public function getListOffrir($id_rapport)
    {
        $liste = DB::table('offrir')
            ->join('medicament', 'offrir.id_medicament', '=', 'medicament.id_medicament')
            ->join('famille', 'medicament.id_famille', '=', 'famille.id_famille')
            ->where('offrir.id_rapport', '=', $id_rapport)
            ->select(
                'offrir.id_medicament',
                'offrir.id_rapport',
                'offrir.qte_offerte',
                'medicament.nom_commercial',
                'famille.lib_famille'
            )
            ->get();
        return $liste;
    }

    public function getOffrir($id_medicament, $id_rapport)
    {
        return DB::table('offrir')
            ->where('id_medicament', '=', $id_medicament)
            ->where('id_rapport', '=', $id_rapport)
            ->first();
    }

    public function getListMedicaments()
    {
        return Medicament::query()
            ->orderBy('nom_commercial')
            ->get();
    }

    public function saveOffrir($id_medicament, $id_rapport, $qte_offerte)
    {
        $existant = $this->getOffrir($id_medicament, $id_rapport);
        if ($existant) {
            DB::table('offrir')
                ->where('id_medicament', '=', $id_medicament)
                ->where('id_rapport', '=', $id_rapport)
                ->update(['qte_offerte' => $qte_offerte]);
        } else {
            DB::table('offrir')->insert([
                'id_medicament' => $id_medicament,
                'id_rapport' => $id_rapport,
                'qte_offerte' => $qte_offerte
            ]);
        }
    }

    public function deleteOffrir($id_medicament, $id_rapport)
    {
        DB::table('offrir')
            ->where('id_medicament', '=', $id_medicament)
            ->where('id_rapport', '=', $id_rapport)
            ->delete();
    }
}

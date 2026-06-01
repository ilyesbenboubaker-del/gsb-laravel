<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RapportVisite extends Model
{
    protected $table = 'rapport_visite';
    protected $primaryKey = 'id_rapport';
    public $timestamps = false;
    protected $fillable = ['id_praticien', 'id_visiteur', 'date_rapport', 'bilan', 'motif'];
}

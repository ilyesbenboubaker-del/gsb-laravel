<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offrir extends Model
{
    protected $table = 'offrir';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = null;
    protected $fillable = ['id_medicament', 'id_rapport', 'qte_offerte'];
}

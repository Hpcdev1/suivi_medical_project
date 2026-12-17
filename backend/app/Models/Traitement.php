<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Traitement extends Model
{
    protected $fillable = [
        'patient_id', 'medecin_id', 'consultation_id', 'intitule',
        'description', 'posologie', 'date_debut', 'date_fin', 'prochain_rdv',
    ];

    protected $casts = [
        'date_debut' => 'date:Y-m-d',
        'date_fin' => 'date:Y-m-d',
        'prochain_rdv' => 'datetime:Y-m-d\TH:i:s',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}

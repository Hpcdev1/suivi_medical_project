<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'patient_id', 'medecin_id', 'date_heure', 'motif', 'statut',
        'rappel_patient_envoye_at', 'rappel_medecin_envoye_at',
    ];

    protected $casts = [
        'date_heure' => 'datetime:Y-m-d\TH:i:s',
        'rappel_patient_envoye_at' => 'datetime',
        'rappel_medecin_envoye_at' => 'datetime',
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

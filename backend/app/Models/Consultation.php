<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'patient_id', 'medecin_id', 'rendez_vous_id',
        'date_consultation', 'motif', 'diagnostic', 'notes',
    ];

    protected $casts = ['date_consultation' => 'datetime:Y-m-d\TH:i:s'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}

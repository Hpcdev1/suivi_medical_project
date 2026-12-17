<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    protected $fillable = ['user_id', 'specialite', 'numero_ordre'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }

    public function traitements()
    {
        return $this->hasMany(Traitement::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}

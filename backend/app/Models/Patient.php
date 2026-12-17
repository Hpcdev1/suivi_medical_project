<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Patient extends Model
{
    protected $fillable = [
        'user_id', 'numero_carnet', 'date_naissance', 'sexe',
        'groupe_sanguin', 'adresse', 'allergies', 'antecedents',
    ];

    protected $casts = ['date_naissance' => 'date:Y-m-d'];

    public static function genererNumeroCarnet(): string
    {
        do {
            $numero = 'CRN-' . now()->format('Y') . '-' . strtoupper(Str::random(6));
        } while (static::where('numero_carnet', $numero)->exists());

        return $numero;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function traitements()
    {
        return $this->hasMany(Traitement::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}

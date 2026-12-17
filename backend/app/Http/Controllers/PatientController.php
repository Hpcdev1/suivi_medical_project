<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

/** Espace patient : tout est limité au carnet du patient connecté. */
class PatientController extends Controller
{
    private function patient(Request $request): Patient
    {
        return $request->user()->patient()->firstOrFail();
    }

    public function dashboard(Request $request)
    {
        $patient = $this->patient($request)->load('user');

        $aVenir = fn () => $patient->rendezVous()
            ->whereIn('statut', ['planifie', 'confirme'])
            ->where('date_heure', '>=', now());

        return [
            'patient' => $patient,
            'stats' => [
                'traitements' => $patient->traitements()->count(),
                'traitements_en_cours' => $patient->traitements()
                    ->where(fn ($q) => $q->whereNull('date_fin')->orWhere('date_fin', '>=', today()))
                    ->count(),
                'consultations' => $patient->consultations()->count(),
                'rdv_a_venir' => $aVenir()->count(),
            ],
            'prochain_rdv' => $aVenir()->with('medecin.user')->orderBy('date_heure')->first(),
            'derniers_traitements' => $patient->traitements()
                ->with('medecin.user')->latest('date_debut')->latest('id')->take(4)->get(),
        ];
    }

    public function carnet(Request $request)
    {
        $patient = $this->patient($request)->load('user');

        return [
            'patient' => $patient,
            'traitements' => $patient->traitements()
                ->with('medecin.user')->latest('date_debut')->latest('id')->get(),
            'consultations' => $patient->consultations()
                ->with('medecin.user')->latest('date_consultation')->get(),
        ];
    }

    public function rendezVous(Request $request)
    {
        return $this->patient($request)->rendezVous()
            ->with('medecin.user')->orderByDesc('date_heure')->get();
    }

    public function consultations(Request $request)
    {
        return $this->patient($request)->consultations()
            ->with('medecin.user')->latest('date_consultation')->get();
    }
}

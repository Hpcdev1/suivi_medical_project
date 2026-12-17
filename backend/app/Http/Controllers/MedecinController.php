<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Espace médecin. */
class MedecinController extends Controller
{
    private function medecin(Request $request): Medecin
    {
        return $request->user()->medecin()->firstOrFail();
    }

    public function dashboard(Request $request)
    {
        $medecin = $this->medecin($request);

        $aVenir = fn () => $medecin->rendezVous()
            ->whereIn('statut', ['planifie', 'confirme'])
            ->where('date_heure', '>=', now());

        return [
            'stats' => [
                'patients' => Patient::count(),
                'rdv_aujourdhui' => $medecin->rendezVous()
                    ->whereIn('statut', ['planifie', 'confirme'])
                    ->whereDate('date_heure', today())->count(),
                'rdv_a_venir' => $aVenir()->count(),
                'traitements' => $medecin->traitements()->count(),
            ],
            'prochains_rdv' => $aVenir()->with('patient.user')->orderBy('date_heure')->take(6)->get(),
            'patients_recents' => Patient::with('user')->latest()->take(5)->get(),
        ];
    }

    public function patients(Request $request)
    {
        $query = Patient::with('user')->withCount(['traitements', 'consultations']);

        if ($s = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($s) {
                $w->where('numero_carnet', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%"));
            });
        }

        if ($request->boolean('all')) {
            return $query->get();
        }

        return $query->latest()->paginate(12);
    }

    public function showPatient(Patient $patient)
    {
        return [
            'patient' => $patient->load('user'),
            'traitements' => $patient->traitements()
                ->with('medecin.user')->latest('date_debut')->latest('id')->get(),
            'consultations' => $patient->consultations()
                ->with('medecin.user')->latest('date_consultation')->get(),
            'rendez_vous' => $patient->rendezVous()
                ->with('medecin.user')->orderByDesc('date_heure')->get(),
        ];
    }

    public function storeTraitement(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'intitule' => 'required|string|max:150',
            'description' => 'nullable|string',
            'posologie' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'prochain_rdv' => 'nullable|date|after:now',
            'consultation_id' => 'nullable|exists:consultations,id',
        ]);

        $medecin = $this->medecin($request);

        if (! empty($data['prochain_rdv'])) {
            $this->verifierDisponibilite($medecin, $data['prochain_rdv'], 'prochain_rdv');
        }

        $traitement = DB::transaction(function () use ($data, $patient, $medecin) {
            $traitement = $patient->traitements()->create($data + ['medecin_id' => $medecin->id]);

            // Le prochain rendez-vous alimente l'agenda et déclenchera les rappels par mail.
            if (! empty($data['prochain_rdv'])) {
                RendezVous::create([
                    'patient_id' => $patient->id,
                    'medecin_id' => $medecin->id,
                    'date_heure' => $data['prochain_rdv'],
                    'motif' => 'Suivi : ' . $data['intitule'],
                    'statut' => 'planifie',
                ]);
            }

            return $traitement;
        });

        return response()->json($traitement->load('medecin.user'), 201);
    }

    public function storeConsultation(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'date_consultation' => 'required|date',
            'motif' => 'required|string|max:255',
            'diagnostic' => 'nullable|string',
            'notes' => 'nullable|string',
            'rendez_vous_id' => 'nullable|exists:rendez_vous,id',
        ]);

        $consultation = Consultation::create($data + [
            'patient_id' => $patient->id,
            'medecin_id' => $this->medecin($request)->id,
        ]);

        if (! empty($data['rendez_vous_id'])) {
            RendezVous::whereKey($data['rendez_vous_id'])->update(['statut' => 'termine']);
        }

        return response()->json($consultation->load(['medecin.user', 'patient.user']), 201);
    }

    public function consultations(Request $request)
    {
        return $this->medecin($request)->consultations()
            ->with('patient.user')->latest('date_consultation')->get();
    }

    public function rendezVous(Request $request)
    {
        $query = $this->medecin($request)->rendezVous()->with('patient.user');

        match ($request->query('filtre')) {
            'a_venir' => $query->whereIn('statut', ['planifie', 'confirme'])
                ->where('date_heure', '>=', now())->orderBy('date_heure'),
            'passes' => $query->where('date_heure', '<', now())->orderByDesc('date_heure'),
            default => $query->orderByDesc('date_heure'),
        };

        return $query->get();
    }

    public function storeRendezVous(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'date_heure' => 'required|date|after:now',
            'motif' => 'nullable|string|max:255',
        ]);

        $medecin = $this->medecin($request);
        $this->verifierDisponibilite($medecin, $data['date_heure'], 'date_heure');

        $rdv = RendezVous::create($data + ['medecin_id' => $medecin->id, 'statut' => 'planifie']);

        return response()->json($rdv->load('patient.user'), 201);
    }

    public function updateRendezVous(Request $request, RendezVous $rendezVous)
    {
        abort_unless($rendezVous->medecin_id === $this->medecin($request)->id, 403);

        $data = $request->validate([
            'statut' => 'required|in:planifie,confirme,termine,annule',
        ]);

        $rendezVous->update($data);

        return $rendezVous->load('patient.user');
    }

    private function verifierDisponibilite(Medecin $medecin, string $dateHeure, string $champ): void
    {
        $pris = $medecin->rendezVous()
            ->whereIn('statut', ['planifie', 'confirme'])
            ->where('date_heure', date('Y-m-d H:i:s', strtotime($dateHeure)))
            ->exists();

        if ($pris) {
            throw ValidationException::withMessages([
                $champ => ['Vous avez déjà un rendez-vous à ce créneau.'],
            ]);
        }
    }
}

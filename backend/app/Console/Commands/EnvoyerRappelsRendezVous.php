<?php

namespace App\Console\Commands;

use App\Mail\RappelRendezVousMedecin;
use App\Mail\RappelRendezVousPatient;
use App\Models\RendezVous;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnvoyerRappelsRendezVous extends Command
{
    protected $signature = 'rappels:envoyer {--jours=2 : Nombre de jours avant le rendez-vous}';

    protected $description = 'Envoie par mail les rappels de rendez-vous au patient et au médecin';

    public function handle(): int
    {
        $limite = now()->addDays((int) $this->option('jours'))->endOfDay();

        $rendezVous = RendezVous::with(['patient.user', 'medecin.user'])
            ->whereIn('statut', ['planifie', 'confirme'])
            ->whereBetween('date_heure', [now(), $limite])
            ->where(fn ($q) => $q->whereNull('rappel_patient_envoye_at')
                ->orWhereNull('rappel_medecin_envoye_at'))
            ->get();

        $envoyes = 0;

        foreach ($rendezVous as $rdv) {
            try {
                if (! $rdv->rappel_patient_envoye_at) {
                    Mail::to($rdv->patient->user->email)->send(new RappelRendezVousPatient($rdv));
                    $rdv->rappel_patient_envoye_at = now();
                    $envoyes++;
                }

                if (! $rdv->rappel_medecin_envoye_at) {
                    Mail::to($rdv->medecin->user->email)->send(new RappelRendezVousMedecin($rdv));
                    $rdv->rappel_medecin_envoye_at = now();
                    $envoyes++;
                }
            } catch (\Throwable $e) {
                Log::error("Rappel RDV #{$rdv->id} : " . $e->getMessage());
                $this->error("Échec pour le RDV #{$rdv->id} : " . $e->getMessage());
            } finally {
                $rdv->save();
            }
        }

        $this->info("{$envoyes} rappel(s) envoyé(s) pour {$rendezVous->count()} rendez-vous.");

        return self::SUCCESS;
    }
}

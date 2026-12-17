<?php

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\Traitement;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ----- Médecins (mot de passe : "password") -----
        $koffi = $this->medecin('Koffi Mensah', 'medecin@hopital.test', 'Médecine générale', 'BJ-0001', '+22997000001');
        $this->medecin('Aïcha Dossou', 'cardio@hopital.test', 'Cardiologie', 'BJ-0002', '+22997000002');

        // ----- Patients -----
        $afi = $this->patient('Afi Adjovi', 'patient@hopital.test', 'F', '1992-04-12', 'O+');
        $marc = $this->patient('Marc Houngbo', 'patient2@hopital.test', 'M', '1985-09-30', 'A+');
        $this->patient('Sènami Gbaguidi', 'patient3@hopital.test', 'F', '2001-01-22', 'B+');

        // ----- Historique d'Afi -----
        $consult = Consultation::create([
            'patient_id' => $afi->id, 'medecin_id' => $koffi->id,
            'date_consultation' => now()->subDays(20),
            'motif' => 'Fièvre et maux de tête persistants',
            'diagnostic' => 'Paludisme simple',
            'notes' => 'Repos conseillé, bonne hydratation.',
        ]);

        Traitement::create([
            'patient_id' => $afi->id, 'medecin_id' => $koffi->id, 'consultation_id' => $consult->id,
            'intitule' => 'Artéméther + Luméfantrine',
            'description' => 'Traitement antipaludique à prendre pendant le repas.',
            'posologie' => '2 comprimés matin et soir pendant 3 jours',
            'date_debut' => now()->subDays(20)->toDateString(),
            'date_fin' => now()->subDays(17)->toDateString(),
        ]);

        Traitement::create([
            'patient_id' => $afi->id, 'medecin_id' => $koffi->id,
            'intitule' => 'Paracétamol 1 g',
            'description' => 'En cas de fièvre ou de douleur.',
            'posologie' => '1 comprimé toutes les 8 heures si besoin',
            'date_debut' => now()->subDays(5)->toDateString(),
            'date_fin' => now()->addDays(5)->toDateString(),
            'prochain_rdv' => now()->addDays(2)->setTime(10, 0),
        ]);

        // ----- Rendez-vous (un dans 2 jours => déclenche un rappel) -----
        RendezVous::create([
            'patient_id' => $afi->id, 'medecin_id' => $koffi->id,
            'date_heure' => now()->addDays(2)->setTime(10, 0),
            'motif' => 'Suivi : Paracétamol 1 g', 'statut' => 'planifie',
        ]);
        RendezVous::create([
            'patient_id' => $marc->id, 'medecin_id' => $koffi->id,
            'date_heure' => now()->addDays(6)->setTime(14, 30),
            'motif' => 'Contrôle tension artérielle', 'statut' => 'confirme',
        ]);
        RendezVous::create([
            'patient_id' => $marc->id, 'medecin_id' => $koffi->id,
            'date_heure' => now()->setTime(16, 0)->addHour(),
            'motif' => 'Bilan annuel', 'statut' => 'planifie',
        ]);
    }

    private function medecin(string $nom, string $email, string $specialite, string $ordre, string $tel): Medecin
    {
        $user = User::create([
            'name' => $nom, 'email' => $email, 'password' => 'password',
            'role' => 'medecin', 'phone' => $tel,
        ]);

        return Medecin::create([
            'user_id' => $user->id, 'specialite' => $specialite, 'numero_ordre' => $ordre,
        ]);
    }

    private function patient(string $nom, string $email, string $sexe, string $naissance, string $groupe): Patient
    {
        $user = User::create([
            'name' => $nom, 'email' => $email, 'password' => 'password', 'role' => 'patient',
        ]);

        return Patient::create([
            'user_id' => $user->id,
            'numero_carnet' => Patient::genererNumeroCarnet(),
            'sexe' => $sexe, 'date_naissance' => $naissance, 'groupe_sanguin' => $groupe,
            'adresse' => 'Cotonou, Bénin',
        ]);
    }
}

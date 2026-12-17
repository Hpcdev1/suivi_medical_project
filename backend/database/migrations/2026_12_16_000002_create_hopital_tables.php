<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero_carnet')->unique(); // le carnet est créé dès l'inscription
            $table->date('date_naissance')->nullable();
            $table->string('sexe', 1)->nullable();
            $table->string('groupe_sanguin', 3)->nullable();
            $table->string('adresse')->nullable();
            $table->text('allergies')->nullable();
            $table->text('antecedents')->nullable();
            $table->timestamps();
        });

        Schema::create('medecins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('specialite')->default('Médecine générale');
            $table->string('numero_ordre')->nullable();
            $table->timestamps();
        });

        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained()->cascadeOnDelete();
            $table->dateTime('date_heure');
            $table->string('motif')->nullable();
            $table->string('statut')->default('planifie'); // planifie | confirme | termine | annule
            $table->timestamp('rappel_patient_envoye_at')->nullable();
            $table->timestamp('rappel_medecin_envoye_at')->nullable();
            $table->timestamps();
            $table->index(['medecin_id', 'date_heure']);
        });

        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->nullOnDelete();
            $table->dateTime('date_consultation');
            $table->string('motif');
            $table->text('diagnostic')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('traitements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained()->cascadeOnDelete();
            $table->foreignId('consultation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('intitule');
            $table->text('description')->nullable();
            $table->string('posologie')->nullable();
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->dateTime('prochain_rdv')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('traitements');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('rendez_vous');
        Schema::dropIfExists('medecins');
        Schema::dropIfExists('patients');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table des étudiants/candidats
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenoms');
            $table->integer('age');
            $table->string('numero_telephone', 20);
            $table->string('email')->nullable();
            $table->string('localisation');
            
            // Entité ciblée
            $table->enum('entite', [
                'centre_formation',
                'auto_ecole',
                'cooperative'
            ]);
            
            // Spécifique Centre de Formation
            $table->enum('filiere', [
                'secretariat',
                'audiovisuel',
                'beaute',
                'digital',
                'gestion',
                'comptabilite',
                'commerce',
                'informatique'
            ])->nullable();
            
            $table->enum('sous_filiere', [
                // Secrétariat
                'bureautique',
                'assistante_direction',
                'secretaire_comptable',
                // Audiovisuel
                'infographie',
                'montage_video',
                'graphisme_2d_3d',
                // Beauté
                'esthetique_cosmetique',
                'decoration',
                // Digital
                'marketing_digital',
                'developpement_web_app',
                // Gestion
                'gestion_projets',
                'gestion_rh',
                // Comptabilité
                'comptabilite_informatisee',
                'comptabilite_gestion_entreprises',
                'banque_finance',
                // Commerce
                'douane_transit',
                'logistique_transport',
                // Informatique
                'maintenance_informatique',
                'reseau_informatique'
            ])->nullable();
            
            $table->enum('diplome', [
                'aqp_3mois',
                'cqp_6mois',
                'dqp_12mois',
                'bts_24mois'
            ])->nullable();
            
            // Spécifique Auto-école
            $table->enum('type_permis', [
                'permis_a',
                'permis_b'
            ])->nullable();
            
            // Statut et validation
            $table->enum('statut', [
                'en_attente',      // Pré-inscription
                'valide',          // Validé par admin
                'en_cours',        // Formation en cours
                'termine',         // Formation terminée
                'abandonne',       // Abandon
                'suspendu'         // Suspendu
            ])->default('en_attente');
            
            // Parrainage et fidélité
            $table->foreignId('parrain_id')->nullable()->constrained('etudiants')->onDelete('set null');
            $table->integer('points_fidelite')->default(0);
            $table->decimal('reduction_parrainage', 10, 2)->default(0);
            
            // Pièces justificatives
            $table->string('cni_path')->nullable();
            $table->string('justificatif_niveau_path')->nullable();
            $table->string('photo_path')->nullable();
            
            // Niveau scolaire requis
            $table->string('niveau_scolaire')->nullable();
            
            // Dates importantes
            $table->date('date_inscription')->nullable();
            $table->date('date_validation')->nullable();
            $table->date('date_debut_formation')->nullable();
            $table->date('date_fin_formation')->nullable();
            
            // Gestion admin
            $table->foreignId('validateur_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes_admin')->nullable();
            
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour performance
            $table->index('numero_telephone');
            $table->index('entite');
            $table->index('statut');
            $table->index(['entite', 'filiere', 'statut']);
        });

        // Table des paiements
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained()->onDelete('cascade');
            $table->string('reference')->unique();
            
            // Montants
            $table->decimal('montant_requis', 10, 2)->default(0);
            $table->decimal('montant_paye', 10, 2)->default(0);
            $table->decimal('montant_restant', 10, 2)->default(0);
            
            // Détails du paiement
            $table->decimal('montant', 10, 2);
            $table->date('date_paiement');
            $table->enum('mode_paiement', [
                'especes',
                'orange_money',
                'mtn_money',
                'virement',
                'cheque'
            ]);
            
            $table->enum('type_frais', [
                'admission',
                'matiere_oeuvre',
                'scolarite',
                'examen',
                'stage_soutenance',
                'toge_location',
                'toge_achat',
                'autre'
            ]);
            
            $table->string('recu_numero')->unique();
            $table->string('recu_path')->nullable();
            
            $table->text('notes')->nullable();
            $table->foreignId('enregistre_par')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index('etudiant_id');
            $table->index('date_paiement');
            $table->index('reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
        Schema::dropIfExists('etudiants');
    }
};

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class RapportController extends Controller
{
    public function index()
    {
        // Données pour les filtres
        $entites = [
            'centre_formation' => 'Centre de Formation',
            'auto_ecole' => 'Auto-école',
            'cooperative' => 'Coopérative'
        ];

        $filieres = [
            'secretariat' => 'Secrétariat',
            'audiovisuel' => 'Audiovisuel',
            'beaute' => 'Beauté',
            'digital' => 'Digital',
            'gestion' => 'Gestion',
            'comptabilite' => 'Comptabilité',
            'commerce' => 'Commerce',
            'informatique' => 'Informatique'
        ];

        // Statistiques rapides pour l'aperçu
        $apercu = $this->getApercuStatistiques();

        return view('admin.rapports.index', compact('entites', 'filieres', 'apercu'));
    }

    public function generer(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'entite' => 'nullable|in:centre_formation,auto_ecole,cooperative',
            'filiere' => 'nullable|string'
        ]);

        $filters = $request->only(['date_debut', 'date_fin', 'entite', 'filiere']);
        
        // Génération des données d'analyse
        $donnees = $this->genererDonneesRapport($filters);
        
        // Configuration PDF
        $pdf = Pdf::loadView('admin.rapports.pdf', compact('donnees', 'filters'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'dpi' => 150,
                'defaultFont' => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true
            ]);

        $filename = 'rapport_cfpam_' . Carbon::parse($filters['date_debut'])->format('Y-m-d') . 
                   '_au_' . Carbon::parse($filters['date_fin'])->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    private function getApercuStatistiques()
    {
        $debutMois = Carbon::now()->startOfMonth();
        $finMois = Carbon::now()->endOfMonth();

        return [
            'total_etudiants' => Etudiant::count(),
            'nouveaux_ce_mois' => Etudiant::whereBetween('created_at', [$debutMois, $finMois])->count(),
            'encaissements_mois' => Paiement::whereBetween('date_paiement', [$debutMois, $finMois])->sum('montant'),
            'taux_validation' => $this->calculerTauxValidation()
        ];
    }

    private function genererDonneesRapport($filters)
    {
        $dateDebut = Carbon::parse($filters['date_debut']);
        $dateFin = Carbon::parse($filters['date_fin']);
        
        // Construction des requêtes avec filtres
        $queryEtudiants = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin]);
        $queryPaiements = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin]);

        if (isset($filters['entite'])) {
            $queryEtudiants->where('entite', $filters['entite']);
            $queryPaiements->whereHas('etudiant', function($q) use ($filters) {
                $q->where('entite', $filters['entite']);
            });
        }

        if (isset($filters['filiere'])) {
            $queryEtudiants->where('filiere', $filters['filiere']);
            $queryPaiements->whereHas('etudiant', function($q) use ($filters) {
                $q->where('filiere', $filters['filiere']);
            });
        }

        return [
            'periode' => [
                'debut' => $dateDebut,
                'fin' => $dateFin,
                'duree_jours' => $dateDebut->diffInDays($dateFin) + 1
            ],
            'filtres' => $filters,
            'vue_generale' => $this->getVueGenerale($queryEtudiants, $queryPaiements),
            'analyse_inscriptions' => $this->getAnalyseInscriptions($queryEtudiants, $dateDebut, $dateFin),
            'analyse_financiere' => $this->getAnalyseFinanciere($queryPaiements, $dateDebut, $dateFin),
            'analyse_performance' => $this->getAnalysePerformance($filters, $dateDebut, $dateFin),
            'tendances' => $this->getAnalyseTendances($dateDebut, $dateFin, $filters),
            'recommandations' => $this->genererRecommandations($filters, $dateDebut, $dateFin),
            'comparaison_precedente' => $this->getComparaisonPeriodePrecedente($dateDebut, $dateFin, $filters)
        ];
    }

    private function getVueGenerale($queryEtudiants, $queryPaiements)
    {
        $etudiants = clone $queryEtudiants;
        $paiements = clone $queryPaiements;

        return [
            'total_inscriptions' => $etudiants->count(),
            'total_encaissements' => $paiements->sum('montant'),
            'moyenne_paiement' => $paiements->avg('montant') ?? 0,
            'repartition_entites' => $etudiants->select('entite', DB::raw('count(*) as total'))
                ->groupBy('entite')->get(),
            'repartition_statuts' => $etudiants->select('statut', DB::raw('count(*) as total'))
                ->groupBy('statut')->get(),
            'modes_paiement' => $paiements->select('mode_paiement', DB::raw('sum(montant) as total'))
                ->groupBy('mode_paiement')->get()
        ];
    }

    private function getAnalyseInscriptions($queryEtudiants, $dateDebut, $dateFin)
{
    // ❌ Ne pas cloner - créer une nouvelle requête à chaque fois
    // $etudiants = clone $queryEtudiants;
    
    // Évolution quotidienne
    $evolutionQuotidienne = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
        ->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as total')
        )
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    // Analyse par filière
    $parFiliere = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
        ->select('filiere', DB::raw('count(*) as total'))
        ->whereNotNull('filiere')
        ->groupBy('filiere')
        ->orderBy('total', 'desc')
        ->get();

    // Taux de validation
    $baseQuery = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin]);
    $totalInscriptions = $baseQuery->count();
    
    $validees = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
        ->whereIn('statut', ['valide', 'en_cours', 'termine'])
        ->count();
    
    $tauxValidation = $totalInscriptions > 0 ? ($validees / $totalInscriptions) * 100 : 0;

    return [
        'evolution_quotidienne' => $evolutionQuotidienne,
        'par_filiere' => $parFiliere,
        'taux_validation' => round($tauxValidation, 2),
        'pic_inscription' => $evolutionQuotidienne->sortByDesc('total')->first(),
        'moyenne_quotidienne' => round($totalInscriptions / max(1, $dateDebut->diffInDays($dateFin) + 1), 2)
    ];
}

    private function getAnalyseFinanciere($queryPaiements, $dateDebut, $dateFin)
{
    // Évolution des encaissements
    $evolutionEncaissements = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])
        ->select(
            DB::raw('DATE(date_paiement) as date'),
            DB::raw('sum(montant) as total')
        )
        ->groupBy('date')
        ->orderBy('date')
        ->get();

    // Analyse par type de frais
    $parTypeFrais = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])
        ->select('type_frais', DB::raw('sum(montant) as total'))
        ->groupBy('type_frais')
        ->orderBy('total', 'desc')
        ->get();

    // Statistiques financières
    $totalEncaissements = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])->sum('montant');
    $nombrePaiements = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])->count();
    $paiementMoyen = $nombrePaiements > 0 ? $totalEncaissements / $nombrePaiements : 0;

    return [
        'evolution_encaissements' => $evolutionEncaissements,
        'par_type_frais' => $parTypeFrais,
        'total_encaissements' => $totalEncaissements,
        'nombre_paiements' => $nombrePaiements,
        'paiement_moyen' => round($paiementMoyen, 2),
        'meilleur_jour' => $evolutionEncaissements->sortByDesc('total')->first(),
        'objectif_realise' => $this->calculerObjectifRealise($totalEncaissements, $dateDebut, $dateFin)
    ];
}

    private function getAnalysePerformance($filters, $dateDebut, $dateFin)
    {
        // Calcul des KPIs de performance
        $totalEtudiants = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])->count();
        $etudiantsActifs = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
            ->where('actif', true)->count();
        
        $tauxActivation = $totalEtudiants > 0 ? ($etudiantsActifs / $totalEtudiants) * 100 : 0;
        
        // Analyse du parrainage
        $parrainages = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
            ->whereNotNull('parrain_id')->count();
        $tauxParrainage = $totalEtudiants > 0 ? ($parrainages / $totalEtudiants) * 100 : 0;

        return [
            'taux_activation' => round($tauxActivation, 2),
            'taux_parrainage' => round($tauxParrainage, 2),
            'delai_moyen_validation' => $this->calculerDelaiMoyenValidation($dateDebut, $dateFin),
            'satisfaction_paiement' => $this->calculerSatisfactionPaiement($dateDebut, $dateFin)
        ];
    }

    private function getAnalyseTendances($dateDebut, $dateFin, $filters)
    {
        // Tendance des inscriptions (croissance/décroissance)
        $premiereMoitie = Etudiant::whereBetween('created_at', [
            $dateDebut, 
            $dateDebut->copy()->addDays($dateDebut->diffInDays($dateFin) / 2)
        ])->count();

        $deuxiemeMoitie = Etudiant::whereBetween('created_at', [
            $dateDebut->copy()->addDays($dateDebut->diffInDays($dateFin) / 2 + 1),
            $dateFin
        ])->count();

        $tendanceInscriptions = $premiereMoitie > 0 ? 
            (($deuxiemeMoitie - $premiereMoitie) / $premiereMoitie) * 100 : 0;

        return [
            'tendance_inscriptions' => round($tendanceInscriptions, 2),
            'filiere_emergente' => $this->getFiliereEmergente($dateDebut, $dateFin),
            'mode_paiement_prefere' => $this->getModePaiementPrefere($dateDebut, $dateFin),
            'projection_fin_annee' => $this->calculerProjectionFinAnnee($dateDebut, $dateFin)
        ];
    }

    private function genererRecommandations($filters, $dateDebut, $dateFin)
    {
        $recommandations = [];

        // Analyse des inscriptions
        $totalInscriptions = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])->count();
        if ($totalInscriptions < 50) {
            $recommandations[] = [
                'type' => 'marketing',
                'priorite' => 'haute',
                'titre' => 'Renforcement des campagnes marketing',
                'description' => 'Le nombre d\'inscriptions est en dessous des objectifs. Il est recommandé d\'intensifier les campagnes de communication.'
            ];
        }

        // Analyse financière
        $encaissements = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])->sum('montant');
        $objectifFinancier = 1000000; // 1M FCFA par mois
        if ($encaissements < $objectifFinancier * 0.8) {
            $recommandations[] = [
                'type' => 'financier',
                'priorite' => 'haute',
                'titre' => 'Optimisation du recouvrement',
                'description' => 'Les encaissements sont inférieurs à 80% de l\'objectif. Mise en place d\'un plan de relance des impayés recommandée.'
            ];
        }

        // Analyse du parrainage
        $tauxParrainage = $this->calculerTauxParrainage($dateDebut, $dateFin);
        if ($tauxParrainage < 15) {
            $recommandations[] = [
                'type' => 'parrainage',
                'priorite' => 'moyenne',
                'titre' => 'Amélioration du système de parrainage',
                'description' => 'Le taux de parrainage est faible. Considérer l\'augmentation des avantages pour les parrains.'
            ];
        }

        return $recommandations;
    }

    private function getComparaisonPeriodePrecedente($dateDebut, $dateFin, $filters)
    {
        $dureePeriode = $dateDebut->diffInDays($dateFin) + 1;
        $debutPrecedente = $dateDebut->copy()->subDays($dureePeriode);
        $finPrecedente = $dateDebut->copy()->subDay();

        $inscriptionsActuelles = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])->count();
        $inscriptionsPrecedentes = Etudiant::whereBetween('created_at', [$debutPrecedente, $finPrecedente])->count();

        $encaissementsActuels = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])->sum('montant');
        $encaissementsPrecedents = Paiement::whereBetween('date_paiement', [$debutPrecedente, $finPrecedente])->sum('montant');

        return [
            'evolution_inscriptions' => $this->calculerEvolution($inscriptionsPrecedentes, $inscriptionsActuelles),
            'evolution_encaissements' => $this->calculerEvolution($encaissementsPrecedents, $encaissementsActuels),
            'inscriptions_precedentes' => $inscriptionsPrecedentes,
            'encaissements_precedents' => $encaissementsPrecedents
        ];
    }

    // Méthodes utilitaires
    private function calculerTauxValidation()
    {
        $total = Etudiant::count();
        if ($total == 0) return 0;
        
        $valides = Etudiant::whereIn('statut', ['valide', 'en_cours', 'termine'])->count();
        return round(($valides / $total) * 100, 2);
    }

    private function calculerObjectifRealise($montant, $dateDebut, $dateFin)
    {
        $objectifMensuel = 1000000; // 1M FCFA
        $nombreMois = $dateDebut->diffInMonths($dateFin) + 1;
        $objectifPeriode = $objectifMensuel * $nombreMois;
        
        return $objectifPeriode > 0 ? round(($montant / $objectifPeriode) * 100, 2) : 0;
    }

    private function calculerDelaiMoyenValidation($dateDebut, $dateFin)
    {
        $etudiants = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
            ->whereNotNull('date_validation')
            ->get();

        if ($etudiants->isEmpty()) return 0;

        $totalJours = $etudiants->sum(function($etudiant) {
            return Carbon::parse($etudiant->created_at)->diffInDays($etudiant->date_validation);
        });

        return round($totalJours / $etudiants->count(), 1);
    }

    private function calculerSatisfactionPaiement($dateDebut, $dateFin)
    {
        $paiementsComplets = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])
            ->where('montant_restant', 0)->count();
        
        $totalPaiements = Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])->count();
        
        return $totalPaiements > 0 ? round(($paiementsComplets / $totalPaiements) * 100, 2) : 0;
    }

    private function getFiliereEmergente($dateDebut, $dateFin)
    {
        return Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
            ->whereNotNull('filiere')
            ->select('filiere', DB::raw('count(*) as total'))
            ->groupBy('filiere')
            ->orderBy('total', 'desc')
            ->first();
    }

    private function getModePaiementPrefere($dateDebut, $dateFin)
    {
        return Paiement::whereBetween('date_paiement', [$dateDebut, $dateFin])
            ->select('mode_paiement', DB::raw('count(*) as total'))
            ->groupBy('mode_paiement')
            ->orderBy('total', 'desc')
            ->first();
    }

    private function calculerProjectionFinAnnee($dateDebut, $dateFin)
    {
        $inscriptionsActuelles = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])->count();
        $joursEcoules = $dateDebut->diffInDays($dateFin) + 1;
        $moyenneQuotidienne = $inscriptionsActuelles / $joursEcoules;
        
        $finAnnee = Carbon::now()->endOfYear();
        $joursRestants = Carbon::now()->diffInDays($finAnnee);
        
        return round($moyenneQuotidienne * $joursRestants);
    }

    private function calculerTauxParrainage($dateDebut, $dateFin)
    {
        $total = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])->count();
        $parraines = Etudiant::whereBetween('created_at', [$dateDebut, $dateFin])
            ->whereNotNull('parrain_id')->count();
        
        return $total > 0 ? round(($parraines / $total) * 100, 2) : 0;
    }

    private function calculerEvolution($ancien, $nouveau)
    {
        if ($ancien == 0) return $nouveau > 0 ? 100 : 0;
        return round((($nouveau - $ancien) / $ancien) * 100, 2);
    }
}
<?php

namespace App\Services;

use App\Models\Etudiant;
use App\Models\Paiement;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatistiqueService
{
    public function getDashboardStats()
    {
        return [
            'etudiants' => $this->getEtudiantsStats(),
            'paiements' => $this->getPaiementsStats(),
            'parrainage' => $this->getParrainageStats(),
            'tendances' => $this->getTendances()
        ];
    }

    private function getEtudiantsStats()
    {
        return [
            'total' => Etudiant::count(),
            'actifs' => Etudiant::where('actif', true)->count(),
            'en_attente' => Etudiant::where('statut', 'en_attente')->count(),
            'valides' => Etudiant::where('statut', 'valide')->count(),
            'en_cours' => Etudiant::where('statut', 'en_cours')->count(),
            'termines' => Etudiant::where('statut', 'termine')->count(),
            
            'par_entite' => Etudiant::select('entite', DB::raw('count(*) as total'))
                ->groupBy('entite')
                ->get()
                ->keyBy('entite'),
            
            'centre_formation' => [
                'total' => Etudiant::where('entite', 'centre_formation')->count(),
                'par_filiere' => Etudiant::where('entite', 'centre_formation')
                    ->select('filiere', DB::raw('count(*) as total'))
                    ->groupBy('filiere')
                    ->get(),
                'par_diplome' => Etudiant::where('entite', 'centre_formation')
                    ->select('diplome', DB::raw('count(*) as total'))
                    ->groupBy('diplome')
                    ->get()
            ],
            
            'auto_ecole' => [
                'total' => Etudiant::where('entite', 'auto_ecole')->count(),
                'permis_a' => Etudiant::where('type_permis', 'permis_a')->count(),
                'permis_b' => Etudiant::where('type_permis', 'permis_b')->count()
            ],
            
            'cooperative' => [
                'total' => Etudiant::where('entite', 'cooperative')->count()
            ],
            
            'nouveaux_ce_mois' => Etudiant::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            
            'valides_ce_mois' => Etudiant::whereMonth('date_validation', now()->month)
                ->whereYear('date_validation', now()->year)
                ->count()
        ];
    }

    private function getPaiementsStats()
    {
        $aujourdhui = Carbon::today();
        $debutMois = Carbon::now()->startOfMonth();
        $debutAnnee = Carbon::now()->startOfYear();

        return [
            'total_encaisse' => Paiement::sum('montant'),
            'encaisse_aujourdhui' => Paiement::whereDate('date_paiement', $aujourdhui)->sum('montant'),
            'encaisse_ce_mois' => Paiement::whereDate('date_paiement', '>=', $debutMois)->sum('montant'),
            'encaisse_cette_annee' => Paiement::whereDate('date_paiement', '>=', $debutAnnee)->sum('montant'),
            
            'nombre_paiements' => Paiement::count(),
            'paiements_aujourdhui' => Paiement::whereDate('date_paiement', $aujourdhui)->count(),
            'paiements_ce_mois' => Paiement::whereDate('date_paiement', '>=', $debutMois)->count(),
            
            'par_mode' => Paiement::select('mode_paiement', DB::raw('sum(montant) as total'), DB::raw('count(*) as nombre'))
                ->groupBy('mode_paiement')
                ->get(),
            
            'par_type_frais' => Paiement::select('type_frais', DB::raw('sum(montant) as total'), DB::raw('count(*) as nombre'))
                ->groupBy('type_frais')
                ->get(),
            
            'evolution_mensuelle' => Paiement::select(
                    DB::raw('MONTH(date_paiement) as mois'),
                    DB::raw('YEAR(date_paiement) as annee'),
                    DB::raw('sum(montant) as total')
                )
                ->whereYear('date_paiement', now()->year)
                ->groupBy('mois', 'annee')
                ->orderBy('mois')
                ->get(),
            
            'top_10_paiements' => Paiement::with('etudiant')
                ->orderBy('montant', 'desc')
                ->limit(10)
                ->get()
        ];
    }

    private function getParrainageStats()
{
    return [
        'total_parrains' => Etudiant::has('filleuls')->count(),
        'total_filleuls' => Etudiant::whereNotNull('parrain_id')->count(),
        'points_distribues' => Etudiant::sum('points_fidelite'),
        'reductions_accordees' => Etudiant::sum('reduction_parrainage'),
        
        'top_parrains' => Etudiant::withCount('filleuls')
            ->having('filleuls_count', '>', 0)
            ->orderBy('filleuls_count', 'desc')
            ->limit(10)
            ->get(),
        
        // ✅ CORRECTION : Calculer la moyenne via une sous-requête
        'moyenne_filleuls' => Etudiant::has('filleuls')
            ->get()
            ->map(fn($etudiant) => $etudiant->filleuls()->count())
            ->avg()
    ];
}
    
    public function getKPIs()
    {
        $totalEtudiants = Etudiant::count();
        $totalPaiements = Paiement::sum('montant');
        
        return [
            'taux_conversion' => $this->calculerTauxConversion(),
            'revenu_moyen_etudiant' => $totalEtudiants > 0 ? $totalPaiements / $totalEtudiants : 0,
            'taux_retention' => $this->calculerTauxRetention(),
            'taux_abandon' => $this->calculerTauxAbandon(),
            'croissance_inscriptions' => $this->calculerCroissanceInscriptions(),
            'prevision_revenus_mois' => $this->previsionsRevenusMois()
        ];
    }
    
    private function calculerTauxConversion(): float
    {
        $enAttente = Etudiant::where('statut', 'en_attente')->count();
        $valides = Etudiant::whereIn('statut', ['valide', 'en_cours', 'termine'])->count();
        $total = $enAttente + $valides;
        
        return $total > 0 ? round(($valides / $total) * 100, 2) : 0;
    }
    
    private function calculerTauxRetention(): float
    {
        $enCours = Etudiant::where('statut', 'en_cours')->count();
        $termines = Etudiant::where('statut', 'termine')->count();
        $abandonnes = Etudiant::where('statut', 'abandonne')->count();
        $total = $enCours + $termines + $abandonnes;
        
        return $total > 0 ? round((($enCours + $termines) / $total) * 100, 2) : 0;
    }
    
    private function calculerTauxAbandon(): float
    {
        $total = Etudiant::whereIn('statut', ['en_cours', 'termine', 'abandonne'])->count();
        $abandonnes = Etudiant::where('statut', 'abandonne')->count();
        
        return $total > 0 ? round(($abandonnes / $total) * 100, 2) : 0;
    }
    
    private function calculerCroissanceInscriptions(): float
    {
        $moisActuel = Etudiant::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        $moisPrecedent = Etudiant::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
            
        return $moisPrecedent > 0 ? round((($moisActuel - $moisPrecedent) / $moisPrecedent) * 100, 2) : 0;
    }
    
    private function previsionsRevenusMois(): float
{
    $sixMoisAgo = now()->subMonths(6);
    
    // Récupérer les totaux mensuels
    $totauxMensuels = Paiement::where('date_paiement', '>=', $sixMoisAgo)
        ->selectRaw('YEAR(date_paiement) as year, MONTH(date_paiement) as month, SUM(montant) as monthly_total')
        ->groupBy('year', 'month')
        ->pluck('monthly_total');
    
    // Calculer la moyenne
    return $totauxMensuels->avg() ?? 0;
}
    
    public function getEvolutionPeriode($dateDebut, $dateFin, $groupBy = 'day')
    {
        $format = match($groupBy) {
            'day' => '%Y-%m-%d',
            'week' => '%Y-%u',
            'month' => '%Y-%m',
            'year' => '%Y',
            default => '%Y-%m-%d'
        };
        
        return [
            'inscriptions' => Etudiant::select(
                    DB::raw("DATE_FORMAT(created_at, '{$format}') as periode"),
                    DB::raw('count(*) as total')
                )
                ->whereBetween('created_at', [$dateDebut, $dateFin])
                ->groupBy('periode')
                ->orderBy('periode')
                ->get(),
                
            'paiements' => Paiement::select(
                    DB::raw("DATE_FORMAT(date_paiement, '{$format}') as periode"),
                    DB::raw('sum(montant) as total'),
                    DB::raw('count(*) as nombre')
                )
                ->whereBetween('date_paiement', [$dateDebut, $dateFin])
                ->groupBy('periode')
                ->orderBy('periode')
                ->get(),
                
            'validations' => Etudiant::select(
                    DB::raw("DATE_FORMAT(date_validation, '{$format}') as periode"),
                    DB::raw('count(*) as total')
                )
                ->whereBetween('date_validation', [$dateDebut, $dateFin])
                ->whereNotNull('date_validation')
                ->groupBy('periode')
                ->orderBy('periode')
                ->get()
        ];
    }
    
    public function getComparaisonEntites()
    {
        $entites = ['centre_formation', 'auto_ecole', 'cooperative'];
        $comparaison = [];
        
        foreach ($entites as $entite) {
            $comparaison[$entite] = [
                'total_etudiants' => Etudiant::where('entite', $entite)->count(),
                'valides' => Etudiant::where('entite', $entite)->where('statut', 'valide')->count(),
                'en_cours' => Etudiant::where('entite', $entite)->where('statut', 'en_cours')->count(),
                'termines' => Etudiant::where('entite', $entite)->where('statut', 'termine')->count(),
                'revenus_totaux' => Paiement::whereHas('etudiant', function($q) use ($entite) {
                    $q->where('entite', $entite);
                })->sum('montant'),
                'revenus_ce_mois' => Paiement::whereHas('etudiant', function($q) use ($entite) {
                    $q->where('entite', $entite);
                })->whereMonth('date_paiement', now()->month)->sum('montant'),
                'taux_paiement_complet' => $this->calculerTauxPaiementCompletEntite($entite)
            ];
        }
        
        return $comparaison;
    }
    
    private function calculerTauxPaiementCompletEntite($entite): float
    {
        $etudiantsEntite = Etudiant::where('entite', $entite)
            ->whereIn('statut', ['valide', 'en_cours', 'termine'])
            ->get();
            
        if ($etudiantsEntite->count() == 0) return 0;
        
        $paiementsComplets = 0;
        foreach ($etudiantsEntite as $etudiant) {
            $dernierPaiement = $etudiant->paiements()->latest()->first();
            if ($dernierPaiement && $dernierPaiement->montant_restant == 0) {
                $paiementsComplets++;
            }
        }
        
        return round(($paiementsComplets / $etudiantsEntite->count()) * 100, 2);
    }

    private function getTendances()
    {
        return [
            'inscriptions_7_derniers_jours' => Etudiant::select(
                    DB::raw('DATE(created_at) as jour'),
                    DB::raw('count(*) as total')
                )
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->groupBy('jour')
                ->orderBy('jour')
                ->get(),
            
            'paiements_7_derniers_jours' => Paiement::select(
                    DB::raw('DATE(date_paiement) as jour'),
                    DB::raw('sum(montant) as total')
                )
                ->where('date_paiement', '>=', Carbon::now()->subDays(7))
                ->groupBy('jour')
                ->orderBy('jour')
                ->get(),
            
            'taux_validation' => $this->calculerTauxValidation(),
            'taux_completion_paiement' => $this->calculerTauxCompletionPaiement()
        ];
    }

    public function getStatistiquesParEntite($entite, $filters = [])
    {
        $query = Etudiant::where('entite', $entite);

        if (isset($filters['date_debut'])) {
            $query->whereDate('created_at', '>=', $filters['date_debut']);
        }

        if (isset($filters['date_fin'])) {
            $query->whereDate('created_at', '<=', $filters['date_fin']);
        }

        return [
            'total' => $query->count(),
            'par_statut' => (clone $query)->select('statut', DB::raw('count(*) as total'))
                ->groupBy('statut')
                ->get(),
            'par_filiere' => (clone $query)->select('filiere', DB::raw('count(*) as total'))
                ->whereNotNull('filiere')
                ->groupBy('filiere')
                ->get(),
            'paiements_total' => Paiement::whereHas('etudiant', function($q) use ($entite) {
                $q->where('entite', $entite);
            })->sum('montant')
        ];
    }

    private function calculerTauxValidation(): float
    {
        $total = Etudiant::count();
        if ($total == 0) return 0;
        
        $valides = Etudiant::whereIn('statut', ['valide', 'en_cours', 'termine'])->count();
        return round(($valides / $total) * 100, 2);
    }

    private function calculerTauxCompletionPaiement(): float
    {
        $derniersPaiements = Paiement::select('etudiant_id', DB::raw('MAX(id) as dernier_paiement_id'))
            ->groupBy('etudiant_id')
            ->get()
            ->pluck('dernier_paiement_id');

        $paiementsComplets = Paiement::whereIn('id', $derniersPaiements)
            ->where('montant_restant', 0)
            ->count();

        $total = $derniersPaiements->count();
        if ($total == 0) return 0;

        return round(($paiementsComplets / $total) * 100, 2);
    }
}

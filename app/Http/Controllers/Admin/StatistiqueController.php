<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatistiqueService;
use Illuminate\Http\Request;

class StatistiqueController extends Controller
{
    private $statistiqueService;

    public function __construct(StatistiqueService $statistiqueService)
    {
        $this->statistiqueService = $statistiqueService;
    }

    public function dashboard()
    {
        $stats = $this->statistiqueService->getDashboardStats();
        return view('admin.statistiques.dashboard', compact('stats'));
    }

    public function parEntite(Request $request, $entite)
    {
        $filters = $request->only(['date_debut', 'date_fin']);
        $stats = $this->statistiqueService->getStatistiquesParEntite($entite, $filters);
        
        return view('admin.statistiques.par-entite', compact('stats', 'entite', 'filters'));
    }

    public function rapportPaiements(Request $request)
    {
        $filters = $request->only(['date_debut', 'date_fin']);
        $paiementService = app(\App\Services\PaiementService::class);
        $stats = $paiementService->getStatistiquesPaiements($filters);
        
        return view('admin.statistiques.paiements', compact('stats', 'filters'));
    }
    
    public function kpi()
    {
        $kpis = $this->statistiqueService->getKPIs();
        $comparaison = $this->statistiqueService->getComparaisonEntites();
        
        return view('admin.statistiques.kpi', compact('kpis', 'comparaison'));
    }
    
    public function evolution(Request $request)
    {
        $dateDebut = $request->get('date_debut', now()->subDays(30)->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->format('Y-m-d'));
        $groupBy = $request->get('group_by', 'day');
        
        $evolution = $this->statistiqueService->getEvolutionPeriode($dateDebut, $dateFin, $groupBy);
        
        return view('admin.statistiques.evolution', compact('evolution', 'dateDebut', 'dateFin', 'groupBy'));
    }
    
    public function parrainage()
    {
        $stats = $this->statistiqueService->getDashboardStats()['parrainage'];
        
        return view('admin.statistiques.parrainage', compact('stats'));
    }
}

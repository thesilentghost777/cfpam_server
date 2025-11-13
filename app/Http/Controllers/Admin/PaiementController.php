<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PaiementService;
use App\Http\Requests\EnregistrerPaiementRequest;
use Illuminate\Http\Request;
use App\Models\Etudiant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaiementController extends Controller
{
    private $paiementService;

    public function __construct(PaiementService $paiementService)
    {
        $this->paiementService = $paiementService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['etudiant_id', 'date_debut', 'date_fin', 'mode_paiement']);
        $paiements = $this->paiementService->getAllPaiements($filters);
        
        return view('admin.paiements.index', compact('paiements', 'filters'));
    }

    public function create(Request $request)
    {
        $etudiantId = $request->get('etudiant_id');
        $etudiant = null;
        
        if ($etudiantId) {
            $etudiant = \App\Models\Etudiant::findOrFail($etudiantId);
        }
        
        return view('admin.paiements.create', compact('etudiant'));
    }

    public function store(EnregistrerPaiementRequest $request)
    {
        try {
            $paiement = $this->paiementService->enregistrerPaiement(
                $request->validated(),
                auth()->id()
            );
            
            return redirect()->route('admin.paiements.show', $paiement->id)
                ->with('success', 'Paiement enregistré avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $paiement = \App\Models\Paiement::with(['etudiant', 'enregistrePar'])->findOrFail($id);
        return view('admin.paiements.show', compact('paiement'));
    }

    public function edit($id)
    {
        $paiement = \App\Models\Paiement::with('etudiant')->findOrFail($id);
        return view('admin.paiements.edit', compact('paiement'));
    }

    public function update(Request $request, $id)
    {
        try {
            $paiement = $this->paiementService->updatePaiement($id, $request->all());
            return redirect()->route('admin.paiements.show', $paiement->id)
                ->with('success', 'Paiement mis à jour avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->paiementService->deletePaiement($id);
            return redirect()->route('admin.paiements.index')
                ->with('success', 'Paiement supprimé avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    public function genererRecu($id)
    {
        try {
            $pdf = $this->paiementService->genererRecu($id);
            return $pdf->download("recu_paiement_{$id}.pdf");
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la génération du reçu: ' . $e->getMessage());
        }
    }


     public function searchEtudiants(Request $request)
    {
        try {
            // Log de démarrage
            Log::info('=== DÉBUT RECHERCHE ÉTUDIANT ===');
            Log::info('Request complète', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'headers' => $request->headers->all(),
                'input' => $request->all()
            ]);
            
            $term = $request->input('q', '');
            Log::info('Terme de recherche', ['term' => $term, 'length' => strlen($term)]);
            
            // Validation
            if (strlen(trim($term)) < 2) {
                Log::info('Terme trop court, retour vide');
                return response()->json([]);
            }
            
            // Vérifier que la table existe
            if (!DB::getSchemaBuilder()->hasTable('etudiants')) {
                Log::error('Table etudiants n\'existe pas!');
                throw new \Exception('Table etudiants introuvable');
            }
            
            Log::info('Démarrage de la requête DB');
            
            // Requête simplifiée pour test
            $etudiants = Etudiant::where('nom', 'LIKE', "%{$term}%")
                ->orWhere('prenoms', 'LIKE', "%{$term}%")
                ->orWhere('numero_telephone', 'LIKE', "%{$term}%")
                ->limit(10)
                ->get(['id', 'nom', 'prenoms', 'numero_telephone', 'email', 'entite', 'localisation']);
            
            Log::info('Requête DB terminée', [
                'count' => $etudiants->count(),
                'sql' => DB::getQueryLog()
            ]);
            
            // Formater les résultats
            $results = $etudiants->map(function($etudiant) {
                return [
                    'id' => $etudiant->id,
                    'nom' => $etudiant->nom,
                    'prenoms' => $etudiant->prenoms,
                    'numero_telephone' => $etudiant->numero_telephone,
                    'email' => $etudiant->email,
                    'entite' => $etudiant->entite,
                    'localisation' => $etudiant->localisation
                ];
            });
            
            Log::info('=== FIN RECHERCHE ÉTUDIANT (SUCCÈS) ===', [
                'results_count' => $results->count()
            ]);
            
            return response()->json($results);
            
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('=== ERREUR BASE DE DONNÉES ===', [
                'message' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings()
            ]);
            
            return response()->json([
                'error' => true,
                'type' => 'database',
                'message' => 'Erreur de base de données: ' . $e->getMessage()
            ], 500);
            
        } catch (\Exception $e) {
            Log::error('=== ERREUR RECHERCHE ÉTUDIANT ===', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => true,
                'type' => 'general',
                'message' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine()
            ], 500);
        }
    }
}

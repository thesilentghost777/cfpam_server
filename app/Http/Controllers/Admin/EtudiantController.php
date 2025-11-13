<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EtudiantService;
use App\Http\Requests\PreInscriptionRequest;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    private $etudiantService;

    public function __construct(EtudiantService $etudiantService)
    {
        $this->etudiantService = $etudiantService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['entite', 'filiere', 'statut', 'search']);
        $etudiants = $this->etudiantService->getAllEtudiants($filters);
        
        return view('admin.etudiants.index', compact('etudiants', 'filters'));
    }

    public function enAttente()
    {
        $etudiants = $this->etudiantService->getEtudiantsEnAttente();
        return view('admin.etudiants.en-attente', compact('etudiants'));
    }

    public function show($id)
    {
        $etudiant = \App\Models\Etudiant::with(['paiements', 'filleuls', 'parrain'])->findOrFail($id);
        return view('admin.etudiants.show', compact('etudiant'));
    }

    public function create()
    {
        return view('admin.etudiants.create');
    }

    public function store(PreInscriptionRequest $request)
    {
        try {
            $etudiant = $this->etudiantService->createPreInscription($request->validated());
            return redirect()->route('admin.etudiants.show', $etudiant->id)
                ->with('success', 'Pré-inscription créée avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $etudiant = \App\Models\Etudiant::findOrFail($id);
        return view('admin.etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, $id)
    {
        try {
            $etudiant = $this->etudiantService->updateEtudiant($id, $request->all());
            return redirect()->route('admin.etudiants.show', $etudiant->id)
                ->with('success', 'Étudiant mis à jour avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    public function valider($id)
    {
        try {
            $etudiant = $this->etudiantService->validerInscription($id, auth()->id());
            return redirect()->route('admin.etudiants.show', $etudiant->id)
                ->with('success', 'Inscription validée avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la validation: ' . $e->getMessage());
        }
    }

    public function toggleActif($id)
    {
        try {
            $etudiant = $this->etudiantService->toggleActif($id);
            $message = $etudiant->actif ? 'Étudiant activé' : 'Étudiant désactivé';
            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->etudiantService->deleteEtudiant($id);
            return redirect()->route('admin.etudiants.index')
                ->with('success', 'Étudiant supprimé avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    public function searchEtudiants(Request $request)
{
    try {
        // Log de démarrage
        Log::info('=== DÉBUT RECHERCHE ÉTUDIANT ===');
        
        $term = $request->input('q', '');
        Log::info('Terme de recherche reçu', ['term' => $term, 'length' => strlen($term)]);
        
        // Validation du terme
        if (strlen(trim($term)) < 2) {
            Log::info('Terme trop court, retour vide');
            return response()->json([]);
        }
        
        // Tentative de recherche
        Log::info('Démarrage de la requête DB');
        
        $etudiants = Etudiant::query()
            ->where(function($q) use ($term) {
                $q->where('nom', 'LIKE', "%{$term}%")
                  ->orWhere('prenoms', 'LIKE', "%{$term}%")
                  ->orWhere('numero_telephone', 'LIKE', "%{$term}%")
                  ->orWhere('email', 'LIKE', "%{$term}%");
            })
            ->where('actif', true)
            ->orderBy('nom')
            ->limit(10)
            ->get(['id', 'nom', 'prenoms', 'numero_telephone', 'email', 'entite', 'localisation']);
        
        Log::info('Requête DB terminée', [
            'count' => $etudiants->count(),
            'etudiants' => $etudiants->toArray()
        ]);
        
        Log::info('=== FIN RECHERCHE ÉTUDIANT (SUCCÈS) ===');
        
        return response()->json($etudiants);
        
    } catch (\Exception $e) {
        // Log détaillé de l'erreur
        Log::error('=== ERREUR RECHERCHE ÉTUDIANT ===', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);
        
        // Retourner une erreur JSON avec détails (en développement)
        return response()->json([
            'error' => true,
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => config('app.debug') ? $e->getTraceAsString() : null
        ], 500);
    }
}
}

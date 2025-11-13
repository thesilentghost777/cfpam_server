<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EtudiantService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ListingController extends Controller
{
    private $etudiantService;

    public function __construct(EtudiantService $etudiantService)
    {
        $this->etudiantService = $etudiantService;
    }

    /**
     * Liste des étudiants validés par entité
     */
    public function parEntite($entite): JsonResponse
    {
        try {
            $etudiants = $this->etudiantService->getEtudiantsValides($entite);
            
            $data = $etudiants->map(function($etudiant) {
                return [
                    'nom_complet' => $etudiant->nom_complet,
                    'filiere' => $etudiant->filiere,
                    'sous_filiere' => $etudiant->sous_filiere,
                    'diplome' => $etudiant->diplome,
                    'type_permis' => $etudiant->type_permis,
                    'date_validation' => $etudiant->date_validation?->format('d/m/Y'),
                    'localisation' => $etudiant->localisation
                ];
            });

            return response()->json([
                'success' => true,
                'total' => $data->count(),
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Liste des étudiants par filière
     */
    public function parFiliere($filiere): JsonResponse
    {
        try {
            $etudiants = $this->etudiantService->getEtudiantsValides('centre_formation', $filiere);
            
            // Grouper par sous-filière et diplôme
            $grouped = $etudiants->groupBy(['sous_filiere', 'diplome']);
            
            $data = $grouped->map(function($sousFiliere, $sousFiliereName) {
                return $sousFiliere->map(function($diplomeGroup, $diplomeName) {
                    return [
                        'nombre' => $diplomeGroup->count(),
                        'etudiants' => $diplomeGroup->map(function($etudiant) {
                            return [
                                'nom_complet' => $etudiant->nom_complet,
                                'date_validation' => $etudiant->date_validation?->format('d/m/Y')
                            ];
                        })
                    ];
                });
            });

            return response()->json([
                'success' => true,
                'filiere' => $filiere,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistiques publiques
     */
    public function statistiquesPubliques(): JsonResponse
    {
        $stats = $this->etudiantService->getStatistiquesGenerales();
        
        // Filtrer pour ne montrer que les données publiques
        $statsPubliques = [
            'total_etudiants_valides' => $stats['valides'],
            'par_entite' => $stats['par_entite']->map(function($item) {
                return [
                    'entite' => $item->entite,
                    'nombre' => $item->total
                ];
            }),
            'par_filiere' => $stats['par_filiere']->map(function($item) {
                return [
                    'filiere' => $item->filiere,
                    'nombre' => $item->total
                ];
            })
        ];

        return response()->json([
            'success' => true,
            'data' => $statsPubliques
        ]);
    }
}

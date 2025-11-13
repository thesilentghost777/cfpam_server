<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EtudiantService;
use App\Http\Requests\PreInscriptionRequest;
use Illuminate\Http\JsonResponse;

class InscriptionController extends Controller
{
    private $etudiantService;

    public function __construct(EtudiantService $etudiantService)
    {
        $this->etudiantService = $etudiantService;
    }

    /**
     * Enregistrer une pré-inscription
     */
    public function preInscrire(PreInscriptionRequest $request): JsonResponse
    {
        try {
            $etudiant = $this->etudiantService->createPreInscription($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Pré-inscription enregistrée avec succès. Nous vous contacterons sous peu.',
                'data' => [
                    'reference' => $etudiant->genererReference(),
                    'nom_complet' => $etudiant->nom_complet,
                    'entite' => $etudiant->entite,
                    'statut' => $etudiant->statut
                ]
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Vérifier le code parrain
     */
    public function verifierParrain($code): JsonResponse
    {
        $parrain = \App\Models\Etudiant::where('id', $code)
            ->first();

        if ($parrain) {
            return response()->json([
                'success' => true,
                'message' => 'Code parrain valide',
                'data' => [
                    'nom_complet' => $parrain->nom_complet,
                    'entite' => $parrain->entite
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Code parrain invalide'
        ], 404);
    }

    /**
     * Obtenir les informations sur les montants requis
     */
    public function getMontants($entite, $type = null): JsonResponse
    {
        $montants = [];

        if ($entite === 'centre_formation') {
            $montants = [
                'aqp_3mois' => [
                    'total' => 75000,
                    'details' => [
                        'admission' => 10000,
                        'matiere_oeuvre' => 15000,
                        'scolarite' => 50000
                    ]
                ],
                'cqp_6mois' => [
                    'total' => 200000,
                    'details' => [
                        'admission' => 10000,
                        'matiere_oeuvre' => 135000,
                        'examen' => 55000
                    ],
                    'subvention' => 'Disponible pour les 15-35 ans'
                ],
                'dqp_12mois' => [
                    'total' => 200000,
                    'details' => [
                        'admission' => 10000,
                        'matiere_oeuvre' => 135000,
                        'examen' => 55000
                    ],
                    'subvention' => 'Disponible pour les 15-35 ans'
                ],
                'bts_24mois' => [
                    'total' => 355000,
                    'details' => [
                        'inscription' => 55000,
                        'scolarite_examen_stage' => 300000
                    ]
                ]
            ];
        } elseif ($entite === 'auto_ecole') {
            $montants = [
                'permis_a' => 45000,
                'permis_b' => 60000
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $montants
        ]);
    }
}

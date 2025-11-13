<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\Etudiant;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PaiementService
{
    public function getAllPaiements($filters = [])
    {
        $query = Paiement::with(['etudiant', 'enregistrePar']);

        if (isset($filters['etudiant_id'])) {
            $query->where('etudiant_id', $filters['etudiant_id']);
        }

        if (isset($filters['date_debut'])) {
            $query->whereDate('date_paiement', '>=', $filters['date_debut']);
        }

        if (isset($filters['date_fin'])) {
            $query->whereDate('date_paiement', '<=', $filters['date_fin']);
        }

        if (isset($filters['mode_paiement'])) {
            $query->where('mode_paiement', $filters['mode_paiement']);
        }

        return $query->latest('date_paiement')->paginate(20);
    }

    public function getPaiementsEtudiant($etudiantId)
    {
        return Paiement::where('etudiant_id', $etudiantId)
            ->with('enregistrePar')
            ->latest('date_paiement')
            ->get();
    }

    public function enregistrerPaiement(array $data, $userId)
    {
        DB::beginTransaction();
        try {
            $etudiant = Etudiant::findOrFail($data['etudiant_id']);

            // Générer références
            $data['reference'] = Paiement::genererReference();
            $data['recu_numero'] = Paiement::genererNumeroRecu();
            $data['enregistre_par'] = $userId;
            $data['date_paiement'] = $data['date_paiement'] ?? now();

            // Calculer montants
            $totalPaye = $etudiant->paiements()->sum('montant') + $data['montant'];
            $montantRequis = $this->getMontantRequis($etudiant);

            // Appliquer réduction parrainage
            $montantRequis -= $etudiant->reduction_parrainage;
            $montantRequis = max(0, $montantRequis);

            $data['montant_requis'] = $montantRequis;
            $data['montant_paye'] = $totalPaye;
            $data['montant_restant'] = max(0, $montantRequis - $totalPaye);

            $paiement = Paiement::create($data);

            // Mettre à jour statut étudiant si paiement complet
            if ($data['montant_restant'] <= 0) {
                $etudiant->update(['statut' => 'en_cours']);
            }

            DB::commit();
            return $paiement;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updatePaiement($id, array $data)
    {
        DB::beginTransaction();
        try {
            $paiement = Paiement::findOrFail($id);
            $paiement->update($data);
            
            // Recalculer les montants
            $paiement->calculerMontantRestant();
            
            DB::commit();
            return $paiement;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deletePaiement($id)
    {
        DB::beginTransaction();
        try {
            $paiement = Paiement::findOrFail($id);
            $etudiantId = $paiement->etudiant_id;
            
            $paiement->delete();
            
            // Recalculer montants restants pour l'étudiant
            $dernierPaiement = Paiement::where('etudiant_id', $etudiantId)->latest()->first();
            if ($dernierPaiement) {
                $dernierPaiement->calculerMontantRestant();
            }
            
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function genererRecu($paiementId)
    {
        $paiement = Paiement::with(['etudiant', 'enregistrePar'])->findOrFail($paiementId);

        $pdf = Pdf::loadView('pdf.recu-paiement', [
            'paiement' => $paiement,
            'etudiant' => $paiement->etudiant
        ]);

        $filename = "recu_{$paiement->recu_numero}.pdf";
        $path = "recus/{$filename}";
        
        Storage::disk('public')->put($path, $pdf->output());
        
        $paiement->update(['recu_path' => $path]);

        return $pdf;
    }

    public function getStatistiquesPaiements($filters = [])
    {
        $query = Paiement::query();

        if (isset($filters['date_debut'])) {
            $query->whereDate('date_paiement', '>=', $filters['date_debut']);
        }

        if (isset($filters['date_fin'])) {
            $query->whereDate('date_paiement', '<=', $filters['date_fin']);
        }

        return [
            'total_encaisse' => $query->sum('montant'),
            'nombre_paiements' => $query->count(),
            'par_mode' => (clone $query)->select('mode_paiement', DB::raw('sum(montant) as total'))
                ->groupBy('mode_paiement')
                ->get(),
            'par_type_frais' => (clone $query)->select('type_frais', DB::raw('sum(montant) as total'))
                ->groupBy('type_frais')
                ->get(),
            'par_jour' => (clone $query)->select(DB::raw('DATE(date_paiement) as jour'), DB::raw('sum(montant) as total'))
                ->groupBy('jour')
                ->orderBy('jour', 'desc')
                ->limit(30)
                ->get()
        ];
    }

    private function getMontantRequis(Etudiant $etudiant): float
    {
        if ($etudiant->entite === 'centre_formation') {
            return match($etudiant->diplome) {
                'aqp_3mois' => 75000,
                'cqp_6mois' => 145000,
                'dqp_12mois' => 145000,
                'bts_24mois' => 355000,
                default => 0
            };
        }

        if ($etudiant->entite === 'auto_ecole') {
            return match($etudiant->type_permis) {
                'permis_a' => 45000,
                'permis_b' => 60000,
                default => 0
            };
        }

        return 0;
    }
}

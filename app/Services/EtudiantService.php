<?php

namespace App\Services;

use App\Models\Etudiant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EtudiantService
{
    public function getAllEtudiants($filters = [])
    {
        $query = Etudiant::with(['parrain', 'validateur', 'paiements']);

        if (isset($filters['entite'])) {
            $query->where('entite', $filters['entite']);
        }

        if (isset($filters['filiere'])) {
            $query->where('filiere', $filters['filiere']);
        }

        if (isset($filters['statut'])) {
            $query->where('statut', $filters['statut']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenoms', 'like', "%{$search}%")
                  ->orWhere('numero_telephone', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate(20);
    }

    public function getEtudiantsEnAttente()
    {
        return Etudiant::enAttente()
            ->with(['parrain'])
            ->latest()
            ->get();
    }

    public function getEtudiantsValides($entite = null, $filiere = null)
    {
        $query = Etudiant::valide()->actif();

        if ($entite) {
            $query->where('entite', $entite);
        }

        if ($filiere) {
            $query->where('filiere', $filiere);
        }

        return $query->orderBy('nom')->get();
    }

    public function createPreInscription(array $data)
    {
        DB::beginTransaction();
        try {
            // Vérifier le parrain si fourni
            if (isset($data['code_parrain'])) {
                $parrain = Etudiant::where('id', $data['code_parrain'])
                    ->where('statut', 'valide')
                    ->first();
                
                if ($parrain) {
                    $data['parrain_id'] = $parrain->id;
                }
            }

            $data['statut'] = 'en_attente';
            $data['date_inscription'] = now();

            // Calculer montant requis par défaut
            $data['montant_requis'] = $this->calculerMontantRequis($data);

            $etudiant = Etudiant::create($data);

            DB::commit();
            return $etudiant;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function validerInscription($id, $validateurId)
    {
        DB::beginTransaction();
        try {
            $etudiant = Etudiant::findOrFail($id);
            
            $etudiant->update([
                'statut' => 'valide',
                'date_validation' => now(),
                'validateur_id' => $validateurId
            ]);

            // Donner points au parrain si existe
            if ($etudiant->parrain_id) {
                $parrain = $etudiant->parrain;
                $parrain->ajouterPointsFidelite(10); // 10 points par filleul
            }

            DB::commit();
            return $etudiant;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateEtudiant($id, array $data)
    {
        $etudiant = Etudiant::findOrFail($id);
        
        // Gérer upload de fichiers si présents
        if (isset($data['cni'])) {
            $data['cni_path'] = $data['cni']->store('etudiants/cni', 'public');
        }
        
        if (isset($data['justificatif_niveau'])) {
            $data['justificatif_niveau_path'] = $data['justificatif_niveau']->store('etudiants/justificatifs', 'public');
        }
        
        if (isset($data['photo'])) {
            $data['photo_path'] = $data['photo']->store('etudiants/photos', 'public');
        }

        $etudiant->update($data);
        return $etudiant;
    }

    public function toggleActif($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->actif = !$etudiant->actif;
        $etudiant->save();
        return $etudiant;
    }

    public function deleteEtudiant($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete();
        return true;
    }

    private function calculerMontantRequis(array $data): float
    {
        if ($data['entite'] === 'centre_formation') {
            return match($data['diplome']) {
                'aqp_3mois' => 75000, // 10000 + 15000 + 50000
                'cqp_6mois' => 145000, // 10000 + 135000
                'dqp_12mois' => 145000,
                'bts_24mois' => 355000,
                default => 0
            };
        }

        if ($data['entite'] === 'auto_ecole') {
            return match($data['type_permis']) {
                'permis_a' => 45000,
                'permis_b' => 60000,
                default => 0
            };
        }

        return 0;
    }

    public function getStatistiquesGenerales()
    {
        return [
            'total' => Etudiant::count(),
            'en_attente' => Etudiant::where('statut', 'en_attente')->count(),
            'valides' => Etudiant::where('statut', 'valide')->count(),
            'en_cours' => Etudiant::where('statut', 'en_cours')->count(),
            'termines' => Etudiant::where('statut', 'termine')->count(),
            'par_entite' => Etudiant::select('entite', DB::raw('count(*) as total'))
                ->groupBy('entite')
                ->get(),
            'par_filiere' => Etudiant::select('filiere', DB::raw('count(*) as total'))
                ->whereNotNull('filiere')
                ->groupBy('filiere')
                ->get()
        ];
    }
}

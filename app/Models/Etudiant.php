<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Etudiant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom',
        'prenoms',
        'age',
        'numero_telephone',
        'email',
        'localisation',
        'entite',
        'filiere',
        'sous_filiere',
        'diplome',
        'type_permis',
        'statut',
        'parrain_id',
        'points_fidelite',
        'reduction_parrainage',
        'cni_path',
        'justificatif_niveau_path',
        'photo_path',
        'niveau_scolaire',
        'date_inscription',
        'date_validation',
        'date_debut_formation',
        'date_fin_formation',
        'validateur_id',
        'notes_admin',
        'actif'
    ];

    protected $casts = [
        'age' => 'integer',
        'points_fidelite' => 'integer',
        'reduction_parrainage' => 'decimal:2',
        'date_inscription' => 'date',
        'date_validation' => 'date',
        'date_debut_formation' => 'date',
        'date_fin_formation' => 'date',
        'actif' => 'boolean'
    ];

    // Relations
    public function parrain(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class, 'parrain_id');
    }

    public function filleuls(): HasMany
    {
        return $this->hasMany(Etudiant::class, 'parrain_id');
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    // Scopes
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeValide($query)
    {
        return $query->where('statut', 'valide');
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeParEntite($query, $entite)
    {
        return $query->where('entite', $entite);
    }

    public function scopeParFiliere($query, $filiere)
    {
        return $query->where('filiere', $filiere);
    }

    // Helpers
    public function getNomCompletAttribute(): string
    {
        return "{$this->prenoms} {$this->nom}";
    }

    public function getMontantTotal(): float
    {
        return $this->paiements->sum('montant');
    }

    public function getMontantRestant(): float
    {
        $paiement = $this->paiements()->latest()->first();
        return $paiement ? $paiement->montant_restant : 0;
    }

    public function ajouterPointsFidelite(int $points): void
    {
        $this->increment('points_fidelite', $points);
        
        // Convertir points en réduction (ex: 10 points = 1000 FCFA)
        $reduction = ($this->points_fidelite * 100);
        $this->update(['reduction_parrainage' => $reduction]);
    }

    public function genererReference(): string
    {
        $prefix = match($this->entite) {
            'centre_formation' => 'CF',
            'auto_ecole' => 'AE',
            'cooperative' => 'CO',
            default => 'ET'
        };

        return $prefix . '-' . now()->format('Ymd') . '-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function scopeSearch($query, $term)
{
    return $query->where(function($q) use ($term) {
        $q->where('nom', 'LIKE', "%{$term}%")
          ->orWhere('prenoms', 'LIKE', "%{$term}%")
          ->orWhere('numero_telephone', 'LIKE', "%{$term}%")
          ->orWhere('email', 'LIKE', "%{$term}%");
    });
}
}

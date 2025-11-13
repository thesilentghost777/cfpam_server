<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'etudiant_id',
        'reference',
        'montant_requis',
        'montant_paye',
        'montant_restant',
        'montant',
        'date_paiement',
        'mode_paiement',
        'type_frais',
        'recu_numero',
        'recu_path',
        'notes',
        'enregistre_par'
    ];

    protected $casts = [
        'montant_requis' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'montant_restant' => 'decimal:2',
        'montant' => 'decimal:2',
        'date_paiement' => 'date'
    ];

    // Relations
    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    // Helpers
    public static function genererReference(): string
    {
        $prefix = 'PAY';
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', now())->count() + 1;
        $number = str_pad($count, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$date}-{$number}";
    }

    public static function genererNumeroRecu(): string
    {
        $prefix = 'RECU';
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', now())->count() + 1;
        $number = str_pad($count, 5, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$date}-{$number}";
    }

    public function calculerMontantRestant(): void
    {
        $totalPaye = $this->etudiant->paiements()->sum('montant');
        $this->montant_paye = $totalPaye;
        $this->montant_restant = max(0, $this->montant_requis - $totalPaye);
        $this->save();
    }
}

<!DOCTYPE html>
<html lang="{{ $isFrench ?? true ? 'fr' : 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport d'Analyse CFPAM</title>
    <style>
        
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #3B82F6, #1E40AF);
            color: white;
            border-radius: 8px;
        }
        
        .header h1 {
            font-size: 24px;
            margin: 0 0 10px 0;
            font-weight: bold;
        }
        
        .header p {
            font-size: 14px;
            margin: 5px 0;
            opacity: 0.9;
        }
        
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1E40AF;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        
        .subsection-title {
            font-size: 14px;
            font-weight: bold;
            color: #374151;
            margin: 15px 0 10px 0;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .stats-row {
            display: table-row;
        }
        
        .stats-cell {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
        }
        
        .stats-value {
            font-size: 20px;
            font-weight: bold;
            color: #1E40AF;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 10px;
            color: #64748B;
            text-transform: uppercase;
        }
        
        .chart-placeholder {
            width: 100%;
            height: 200px;
            background: #F1F5F9;
            border: 2px dashed #CBD5E1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 15px 0;
            border-radius: 8px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        .table th,
        .table td {
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
        }
        
        .table th {
            background: #F8FAFC;
            font-weight: bold;
            color: #374151;
        }
        
        .highlight-box {
            background: #FEF3C7;
            border: 1px solid #F59E0B;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
        }
        
        .recommendation {
            background: #ECFDF5;
            border-left: 4px solid #10B981;
            padding: 15px;
            margin: 10px 0;
        }
        
        .recommendation-title {
            font-weight: bold;
            color: #065F46;
            margin-bottom: 5px;
        }
        
        .evolution-positive {
            color: #059669;
            font-weight: bold;
        }
        
        .evolution-negative {
            color: #DC2626;
            font-weight: bold;
        }
        
        .evolution-neutral {
            color: #6B7280;
            font-weight: bold;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .font-bold {
            font-weight: bold;
        }
        
        .text-sm {
            font-size: 10px;
        }
        
        .mb-2 {
            margin-bottom: 8px;
        }
        
        .mb-4 {
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <!-- Page de couverture -->
    <div class="header">
        <h1>RAPPORT D'ANALYSE STRATÉGIQUE</h1>
        <p><strong>CFPAM GROUPE</strong></p>
        <p>Période: {{ \Carbon\Carbon::parse($donnees['periode']['debut'])->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($donnees['periode']['fin'])->format('d/m/Y') }}</p>
        <p>Généré le: {{ now()->format('d/m/Y à H:i') }}</p>
        @if(isset($filtres['entite']))
            <p>Entité: {{ ucfirst(str_replace('_', ' ', $filtres['entite'])) }}</p>
        @endif
        @if(isset($filtres['filiere']))
            <p>Filière: {{ ucfirst(str_replace('_', ' ', $filtres['filiere'])) }}</p>
        @endif
    </div>

    <!-- Résumé Exécutif -->
    <div class="section">
        <h2 class="section-title">RÉSUMÉ EXÉCUTIF</h2>
        
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-value">{{ number_format($donnees['vue_generale']['total_inscriptions']) }}</div>
                    <div class="stats-label">Nouvelles Inscriptions</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-value">{{ number_format($donnees['vue_generale']['total_encaissements']) }} F</div>
                    <div class="stats-label">Encaissements Totaux</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-value">{{ number_format($donnees['vue_generale']['moyenne_paiement']) }} F</div>
                    <div class="stats-label">Paiement Moyen</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-value">{{ $donnees['periode']['duree_jours'] }}</div>
                    <div class="stats-label">Jours Analysés</div>
                </div>
            </div>
        </div>

        <div class="highlight-box">
            <p><strong>Points Clés de la Période:</strong></p>
            <ul>
                <li>Performance des inscriptions: 
                    @if($donnees['comparaison_precedente']['evolution_inscriptions'] > 0)
                        <span class="evolution-positive">+{{ $donnees['comparaison_precedente']['evolution_inscriptions'] }}%</span> par rapport à la période précédente
                    @elseif($donnees['comparaison_precedente']['evolution_inscriptions'] < 0)
                        <span class="evolution-negative">{{ $donnees['comparaison_precedente']['evolution_inscriptions'] }}%</span> par rapport à la période précédente
                    @else
                        <span class="evolution-neutral">Stable</span> par rapport à la période précédente
                    @endif
                </li>
                <li>Évolution financière: 
                    @if($donnees['comparaison_precedente']['evolution_encaissements'] > 0)
                        <span class="evolution-positive">+{{ $donnees['comparaison_precedente']['evolution_encaissements'] }}%</span>
                    @elseif($donnees['comparaison_precedente']['evolution_encaissements'] < 0)
                        <span class="evolution-negative">{{ $donnees['comparaison_precedente']['evolution_encaissements'] }}%</span>
                    @else
                        <span class="evolution-neutral">Stable</span>
                    @endif
                </li>
                <li>Taux de validation: <strong>{{ $donnees['analyse_inscriptions']['taux_validation'] }}%</strong></li>
                <li>Objectif financier réalisé: <strong>{{ $donnees['analyse_financiere']['objectif_realise'] }}%</strong></li>
            </ul>
        </div>
    </div>

    <!-- Analyse des Inscriptions -->
    <div class="section page-break">
        <h2 class="section-title">ANALYSE DES INSCRIPTIONS</h2>
        
        <h3 class="subsection-title">Performance Globale</h3>
        <p>Durant la période analysée de {{ $donnees['periode']['duree_jours'] }} jours, CFPAM a enregistré <strong>{{ number_format($donnees['vue_generale']['total_inscriptions']) }} nouvelles inscriptions</strong>, soit une moyenne de <strong>{{ $donnees['analyse_inscriptions']['moyenne_quotidienne'] }} inscriptions par jour</strong>.</p>

        @if($donnees['analyse_inscriptions']['pic_inscription'])
        <p>Le pic d'inscriptions a été atteint le <strong>{{ \Carbon\Carbon::parse($donnees['analyse_inscriptions']['pic_inscription']->date)->format('d/m/Y') }}</strong> avec <strong>{{ $donnees['analyse_inscriptions']['pic_inscription']->total }} inscriptions</strong>.</p>
        @endif

        <h3 class="subsection-title">Répartition par Entité</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Entité</th>
                    <th>Nombre d'inscriptions</th>
                    <th>Pourcentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees['vue_generale']['repartition_entites'] as $entite)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $entite->entite)) }}</td>
                    <td>{{ $entite->total }}</td>
                    <td>{{ $donnees['vue_generale']['total_inscriptions'] > 0 ? round(($entite->total / $donnees['vue_generale']['total_inscriptions']) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($donnees['analyse_inscriptions']['par_filiere']->count() > 0)
        <h3 class="subsection-title">Top 5 des Filières</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Filière</th>
                    <th>Inscriptions</th>
                    <th>Part de marché</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees['analyse_inscriptions']['par_filiere']->take(5) as $filiere)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $filiere->filiere)) }}</td>
                    <td>{{ $filiere->total }}</td>
                    <td>{{ $donnees['vue_generale']['total_inscriptions'] > 0 ? round(($filiere->total / $donnees['vue_generale']['total_inscriptions']) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="chart-placeholder">
            <p>Graphique d'évolution des inscriptions quotidiennes</p>
        </div>
    </div>

    <!-- Analyse Financière -->
    <div class="section page-break">
        <h2 class="section-title">ANALYSE FINANCIÈRE</h2>
        
        <h3 class="subsection-title">Performance des Encaissements</h3>
        <p>Les encaissements totaux s'élèvent à <strong>{{ number_format($donnees['analyse_financiere']['total_encaissements']) }} FCFA</strong> sur {{ $donnees['analyse_financiere']['nombre_paiements'] }} paiements, soit un paiement moyen de <strong>{{ number_format($donnees['analyse_financiere']['paiement_moyen']) }} FCFA</strong>.</p>

        @if($donnees['analyse_financiere']['meilleur_jour'])
        <p>Le meilleur jour en termes d'encaissements a été le <strong>{{ \Carbon\Carbon::parse($donnees['analyse_financiere']['meilleur_jour']->date)->format('d/m/Y') }}</strong> avec <strong>{{ number_format($donnees['analyse_financiere']['meilleur_jour']->total) }} FCFA</strong>.</p>
        @endif

        <div class="highlight-box">
            <p><strong>Réalisation de l'objectif:</strong> {{ $donnees['analyse_financiere']['objectif_realise'] }}% de l'objectif mensuel atteint</p>
            @if($donnees['analyse_financiere']['objectif_realise'] >= 100)
                <p style="color: #059669;">✓ Objectif dépassé ! Excellente performance financière.</p>
            @elseif($donnees['analyse_financiere']['objectif_realise'] >= 80)
                <p style="color: #D97706;">⚠ Objectif presque atteint. Effort supplémentaire requis.</p>
            @else
                <p style="color: #DC2626;">⚠ Objectif non atteint. Plan d'action recommandé.</p>
            @endif
        </div>

        <h3 class="subsection-title">Répartition par Type de Frais</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Type de Frais</th>
                    <th>Montant (FCFA)</th>
                    <th>Pourcentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees['analyse_financiere']['par_type_frais'] as $type)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $type->type_frais)) }}</td>
                    <td>{{ number_format($type->total) }}</td>
                    <td>{{ $donnees['analyse_financiere']['total_encaissements'] > 0 ? round(($type->total / $donnees['analyse_financiere']['total_encaissements']) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3 class="subsection-title">Modes de Paiement Préférés</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Mode de Paiement</th>
                    <th>Montant (FCFA)</th>
                    <th>Utilisation</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donnees['vue_generale']['modes_paiement'] as $mode)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $mode->mode_paiement)) }}</td>
                    <td>{{ number_format($mode->total) }}</td>
                    <td>{{ $donnees['analyse_financiere']['total_encaissements'] > 0 ? round(($mode->total / $donnees['analyse_financiere']['total_encaissements']) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="chart-placeholder">
            <p>Graphique d'évolution des encaissements quotidiens</p>
        </div>
    </div>

    <!-- Analyse de Performance -->
    <div class="section page-break">
        <h2 class="section-title">INDICATEURS DE PERFORMANCE</h2>
        
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stats-value">{{ $donnees['analyse_performance']['taux_activation'] }}%</div>
                    <div class="stats-label">Taux d'Activation</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-value">{{ $donnees['analyse_performance']['taux_parrainage'] }}%</div>
                    <div class="stats-label">Taux de Parrainage</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-value">{{ $donnees['analyse_performance']['delai_moyen_validation'] }}</div>
                    <div class="stats-label">Délai Moyen Validation (jours)</div>
                </div>
                <div class="stats-cell">
                    <div class="stats-value">{{ $donnees['analyse_performance']['satisfaction_paiement'] }}%</div>
                    <div class="stats-label">Satisfaction Paiement</div>
                </div>
            </div>
        </div>

        <h3 class="subsection-title">Analyse Comparative</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Indicateur</th>
                    <th>Période Actuelle</th>
                    <th>Période Précédente</th>
                    <th>Évolution</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Inscriptions</td>
                    <td>{{ number_format($donnees['vue_generale']['total_inscriptions']) }}</td>
                    <td>{{ number_format($donnees['comparaison_precedente']['inscriptions_precedentes']) }}</td>
                    <td class="{{ $donnees['comparaison_precedente']['evolution_inscriptions'] > 0 ? 'evolution-positive' : ($donnees['comparaison_precedente']['evolution_inscriptions'] < 0 ? 'evolution-negative' : 'evolution-neutral') }}">
                        {{ $donnees['comparaison_precedente']['evolution_inscriptions'] > 0 ? '+' : '' }}{{ $donnees['comparaison_precedente']['evolution_inscriptions'] }}%
                    </td>
                </tr>
                <tr>
                    <td>Encaissements</td>
                    <td>{{ number_format($donnees['vue_generale']['total_encaissements']) }} F</td>
                    <td>{{ number_format($donnees['comparaison_precedente']['encaissements_precedents']) }} F</td>
                    <td class="{{ $donnees['comparaison_precedente']['evolution_encaissements'] > 0 ? 'evolution-positive' : ($donnees['comparaison_precedente']['evolution_encaissements'] < 0 ? 'evolution-negative' : 'evolution-neutral') }}">
                        {{ $donnees['comparaison_precedente']['evolution_encaissements'] > 0 ? '+' : '' }}{{ $donnees['comparaison_precedente']['evolution_encaissements'] }}%
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Tendances et Projections -->
    <div class="section page-break">
        <h2 class="section-title">TENDANCES ET PROJECTIONS</h2>
        
        <h3 class="subsection-title">Analyse des Tendances</h3>
        <p>L'analyse des tendances révèle une évolution 
            @if($donnees['tendances']['tendance_inscriptions'] > 5)
                <span class="evolution-positive">très positive (+{{ $donnees['tendances']['tendance_inscriptions'] }}%)</span>
            @elseif($donnees['tendances']['tendance_inscriptions'] > 0)
                <span class="evolution-positive">positive (+{{ $donnees['tendances']['tendance_inscriptions'] }}%)</span>
            @elseif($donnees['tendances']['tendance_inscriptions'] > -5)
                <span class="evolution-neutral">stable ({{ $donnees['tendances']['tendance_inscriptions'] }}%)</span>
            @else
                <span class="evolution-negative">préoccupante ({{ $donnees['tendances']['tendance_inscriptions'] }}%)</span>
            @endif
            des inscriptions entre la première et la seconde moitié de la période.
        </p>

        @if($donnees['tendances']['filiere_emergente'])
        <p><strong>Filière émergente:</strong> {{ ucfirst(str_replace('_', ' ', $donnees['tendances']['filiere_emergente']->filiere)) }} avec {{ $donnees['tendances']['filiere_emergente']->total }} inscriptions.</p>
        @endif

        @if($donnees['tendances']['mode_paiement_prefere'])
        <p><strong>Mode de paiement préféré:</strong> {{ ucfirst(str_replace('_', ' ', $donnees['tendances']['mode_paiement_prefere']->mode_paiement)) }} ({{ $donnees['tendances']['mode_paiement_prefere']->total }} utilisations).</p>
        @endif

        <div class="highlight-box">
            <p><strong>Projection fin d'année:</strong> Basée sur les tendances actuelles, nous projetons <strong>{{ number_format($donnees['tendances']['projection_fin_annee']) }} inscriptions supplémentaires</strong> d'ici la fin de l'année.</p>
        </div>

        <div class="chart-placeholder">
            <p>Graphique de projection des inscriptions futures</p>
        </div>
    </div>

    <!-- Recommandations Stratégiques -->
    <div class="section page-break">
        <h2 class="section-title">RECOMMANDATIONS STRATÉGIQUES</h2>
        
        @if(count($donnees['recommandations']) > 0)
            @foreach($donnees['recommandations'] as $recommandation)
            <div class="recommendation">
                <div class="recommendation-title">
                    @switch($recommandation['priorite'])
                        @case('haute')
                            🔴 PRIORITÉ HAUTE:
                            @break
                        @case('moyenne')
                            🟡 PRIORITÉ MOYENNE:
                            @break
                        @default
                            🟢 PRIORITÉ FAIBLE:
                    @endswitch
                    {{ $recommandation['titre'] }}
                </div>
                <p>{{ $recommandation['description'] }}</p>
            </div>
            @endforeach
        @else
            <div class="recommendation">
                <div class="recommendation-title">✅ PERFORMANCE EXCELLENTE</div>
                <p>Tous les indicateurs sont dans les objectifs. Continuez sur cette lancée et maintenez les bonnes pratiques actuelles.</p>
            </div>
        @endif

        <h3 class="subsection-title">Plan d'Action Recommandé</h3>
        <ol>
            <li><strong>Court terme (1-3 mois):</strong> Optimiser les processus de validation et améliorer le taux de conversion.</li>
            <li><strong>Moyen terme (3-6 mois):</strong> Développer les filières les plus performantes et renforcer le système de parrainage.</li>
            <li><strong>Long terme (6-12 mois):</strong> Expansion stratégique et diversification de l'offre de formation.</li>
        </ol>
    </div>

    <!-- Conclusion -->
    <div class="section page-break">
        <h2 class="section-title">CONCLUSION</h2>
        
        <p>Cette analyse de la période du {{ \Carbon\Carbon::parse($donnees['periode']['debut'])->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($donnees['periode']['fin'])->format('d/m/Y') }} révèle une performance 
            @if($donnees['comparaison_precedente']['evolution_inscriptions'] > 10 && $donnees['comparaison_precedente']['evolution_encaissements'] > 10)
                <strong>exceptionnelle</strong>
            @elseif($donnees['comparaison_precedente']['evolution_inscriptions'] > 0 && $donnees['comparaison_precedente']['evolution_encaissements'] > 0)
                <strong>positive</strong>
            @elseif($donnees['comparaison_precedente']['evolution_inscriptions'] >= 0 || $donnees['comparaison_precedente']['evolution_encaissements'] >= 0)
                <strong>mitigée</strong>
            @else
                <strong>préoccupante</strong>
            @endif
            de CFPAM Groupe.
        </p>

        <p>Les points forts identifiés incluent:</p>
        <ul>
            <li>Un taux de validation de {{ $donnees['analyse_inscriptions']['taux_validation'] }}%</li>
            <li>Une diversification réussie des modes de paiement</li>
            <li>Une croissance {{ $donnees['comparaison_precedente']['evolution_inscriptions'] > 0 ? 'positive' : 'à surveiller' }} des inscriptions</li>
        </ul>

        <p>Les axes d'amélioration prioritaires sont:</p>
        <ul>
            @foreach($donnees['recommandations'] as $recommandation)
                @if($recommandation['priorite'] === 'haute')
                <li>{{ $recommandation['titre'] }}</li>
                @endif
            @endforeach
        </ul>

        <div class="highlight-box text-center">
            <p><strong>Ce rapport a été généré automatiquement le {{ now()->format('d/m/Y à H:i') }}</strong></p>
            <p>Pour toute question ou analyse complémentaire, contactez l'équipe d'analyse CFPAM.</p>
        </div>
    </div>
</body>
</html>
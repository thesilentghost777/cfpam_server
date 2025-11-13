@extends('layouts.admin')

@section('title', $isFrench ? 'Indicateurs Clés de Performance' : 'Key Performance Indicators')

@section('page-content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-yellow-50">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-yellow-500 mb-2">
                        {{ $isFrench ? '📈 KPI - Indicateurs Clés' : '📈 KPI - Key Indicators' }}
                    </h1>
                    <p class="text-gray-600">{{ $isFrench ? 'Analyse approfondie des performances' : 'In-depth performance analysis' }}</p>
                </div>
                <a href="{{ route('admin.cfpam.dashboard') }}" class="bg-white hover:bg-gray-100 text-gray-800 px-6 py-3 rounded-lg shadow-md transition">
                    <i class="fas fa-arrow-left mr-2"></i>{{ $isFrench ? 'Retour' : 'Back' }}
                </a>
            </div>
        </div>

        <!-- KPI Principaux -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Taux de Conversion -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-percentage text-4xl text-blue-500"></i>
                    <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">KPI</span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-2">{{ $kpis['taux_conversion'] }}%</p>
                <p class="text-gray-600 font-medium">{{ $isFrench ? 'Taux de Conversion' : 'Conversion Rate' }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $isFrench ? 'Pré-inscriptions → Validations' : 'Pre-registration → Validation' }}</p>
            </div>

            <!-- Revenu Moyen par Étudiant -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-hand-holding-usd text-4xl text-yellow-500"></i>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-semibold">FCFA</span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-2">{{ number_format($kpis['revenu_moyen_etudiant'], 0, ',', ' ') }}</p>
                <p class="text-gray-600 font-medium">{{ $isFrench ? 'Revenu Moyen / Étudiant' : 'Average Revenue / Student' }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $isFrench ? 'Revenus totaux ÷ Total étudiants' : 'Total revenue ÷ Total students' }}</p>
            </div>

            <!-- Taux de Rétention -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-user-check text-4xl text-green-500"></i>
                    <span class="text-xs bg-green-100 text-green-800 px-3 py-1 rounded-full font-semibold">%</span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-2">{{ $kpis['taux_retention'] }}%</p>
                <p class="text-gray-600 font-medium">{{ $isFrench ? 'Taux de Rétention' : 'Retention Rate' }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $isFrench ? 'Étudiants actifs vs abandons' : 'Active students vs dropouts' }}</p>
            </div>

            <!-- Taux d'Abandon -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-user-times text-4xl text-red-500"></i>
                    <span class="text-xs bg-red-100 text-red-800 px-3 py-1 rounded-full font-semibold">%</span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-2">{{ $kpis['taux_abandon'] }}%</p>
                <p class="text-gray-600 font-medium">{{ $isFrench ? 'Taux d\'Abandon' : 'Dropout Rate' }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $isFrench ? 'À surveiller de près' : 'To monitor closely' }}</p>
            </div>

            <!-- Croissance -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-chart-line text-4xl text-purple-500"></i>
                    <span class="text-xs {{ $kpis['croissance_inscriptions'] >= 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-3 py-1 rounded-full font-semibold">
                        {{ $kpis['croissance_inscriptions'] >= 0 ? '↑' : '↓' }}
                    </span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-2">{{ $kpis['croissance_inscriptions'] > 0 ? '+' : '' }}{{ $kpis['croissance_inscriptions'] }}%</p>
                <p class="text-gray-600 font-medium">{{ $isFrench ? 'Croissance Mensuelle' : 'Monthly Growth' }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $isFrench ? 'Vs mois précédent' : 'Vs previous month' }}</p>
            </div>

            <!-- Prévisions -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-indigo-500">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-crystal-ball text-4xl text-indigo-500"></i>
                    <span class="text-xs bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-semibold">{{ $isFrench ? 'Prévision' : 'Forecast' }}</span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-2">{{ number_format($kpis['prevision_revenus_mois'], 0, ',', ' ') }}</p>
                <p class="text-gray-600 font-medium">{{ $isFrench ? 'Prévision Revenus Mois' : 'Monthly Revenue Forecast' }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $isFrench ? 'Basé sur 6 derniers mois' : 'Based on last 6 months' }}</p>
            </div>
        </div>

        <!-- Comparaison par Entité -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-building text-blue-600 mr-3"></i>
                {{ $isFrench ? 'Comparaison par Entité' : 'Comparison by Entity' }}
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-50 to-yellow-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Entité' : 'Entity' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Total' : 'Total' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Validés' : 'Validated' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'En Cours' : 'In Progress' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Terminés' : 'Completed' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Revenus Totaux' : 'Total Revenue' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Ce Mois' : 'This Month' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Taux Paiement' : 'Payment Rate' }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($comparaison as $entite => $data)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    {{ $entite === 'centre_formation' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $entite === 'auto_ecole' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $entite === 'cooperative' ? 'bg-green-100 text-green-800' : '' }}">
                                    {{ $isFrench ? ucfirst(str_replace('_', ' ', $entite)) : ucfirst(str_replace('_', ' ', $entite)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-gray-800">{{ number_format($data['total_etudiants']) }}</td>
                            <td class="px-6 py-4 text-center text-green-600 font-semibold">{{ number_format($data['valides']) }}</td>
                            <td class="px-6 py-4 text-center text-blue-600 font-semibold">{{ number_format($data['en_cours']) }}</td>
                            <td class="px-6 py-4 text-center text-purple-600 font-semibold">{{ number_format($data['termines']) }}</td>
                            <td class="px-6 py-4 text-center font-bold text-gray-800">{{ number_format($data['revenus_totaux'], 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4 text-center font-semibold text-yellow-600">{{ number_format($data['revenus_ce_mois'], 0, ',', ' ') }} FCFA</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-gradient-to-r from-blue-500 to-green-500 h-2 rounded-full" style="width: {{ $data['taux_paiement_complet'] }}%"></div>
                                    </div>
                                    <span class="font-bold text-sm">{{ $data['taux_paiement_complet'] }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Graphique Comparatif -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-chart-bar text-yellow-600 mr-3"></i>
                {{ $isFrench ? 'Comparaison Visuelle des Revenus' : 'Visual Revenue Comparison' }}
            </h3>
            <canvas id="comparaisonChart" class="max-h-96"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('comparaisonChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json(array_keys($comparaison)),
            datasets: [
                {
                    label: '{{ $isFrench ? "Revenus Totaux" : "Total Revenue" }}',
                    data: @json(array_column($comparaison, 'revenus_totaux')),
                    backgroundColor: '#3B82F6',
                    borderRadius: 8
                },
                {
                    label: '{{ $isFrench ? "Revenus Ce Mois" : "Revenue This Month" }}',
                    data: @json(array_column($comparaison, 'revenus_ce_mois')),
                    backgroundColor: '#EAB308',
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' FCFA';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection

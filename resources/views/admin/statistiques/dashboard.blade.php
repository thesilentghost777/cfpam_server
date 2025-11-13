@extends('layouts.admin')

@section('title', $isFrench ? 'Tableau de Bord Statistiques' : 'Statistics Dashboard')

@section('page-content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-yellow-50">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-yellow-500 mb-2">
                {{ $isFrench ? '📊 Tableau de Bord' : '📊 Dashboard' }}
            </h1>
            <p class="text-gray-600">{{ $isFrench ? 'Vue d\'ensemble des indicateurs clés de performance' : 'Overview of key performance indicators' }}</p>
        </div>

        <!-- Navigation rapide -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('admin.statistiques.kpi') }}" class="bg-white hover:bg-blue-50 border-2 border-blue-200 rounded-xl p-4 text-center transition-all hover:shadow-lg">
                <i class="fas fa-chart-line text-3xl text-blue-600 mb-2"></i>
                <p class="font-semibold text-gray-800">{{ $isFrench ? 'KPI' : 'KPI' }}</p>
            </a>
            <a href="{{ route('admin.statistiques.evolution') }}" class="bg-white hover:bg-yellow-50 border-2 border-yellow-200 rounded-xl p-4 text-center transition-all hover:shadow-lg">
                <i class="fas fa-chart-area text-3xl text-yellow-600 mb-2"></i>
                <p class="font-semibold text-gray-800">{{ $isFrench ? 'Évolution' : 'Evolution' }}</p>
            </a>
            <a href="{{ route('admin.statistiques.parrainage') }}" class="bg-white hover:bg-green-50 border-2 border-green-200 rounded-xl p-4 text-center transition-all hover:shadow-lg">
                <i class="fas fa-users text-3xl text-green-600 mb-2"></i>
                <p class="font-semibold text-gray-800">{{ $isFrench ? 'Parrainage' : 'Referral' }}</p>
            </a>
            <a href="{{ route('admin.statistiques.paiements') }}" class="bg-white hover:bg-purple-50 border-2 border-purple-200 rounded-xl p-4 text-center transition-all hover:shadow-lg">
                <i class="fas fa-money-bill-wave text-3xl text-purple-600 mb-2"></i>
                <p class="font-semibold text-gray-800">{{ $isFrench ? 'Paiements' : 'Payments' }}</p>
            </a>
        </div>

        <!-- Cartes KPI principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Étudiants -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-user-graduate text-4xl opacity-80"></i>
                    <span class="text-sm bg-white/20 px-3 py-1 rounded-full">{{ $isFrench ? 'Total' : 'Total' }}</span>
                </div>
                <p class="text-3xl font-bold mb-1">{{ number_format($stats['etudiants']['total']) }}</p>
                <p class="text-blue-100 text-sm">{{ $isFrench ? 'Étudiants' : 'Students' }}</p>
                <div class="mt-3 text-xs">
                    <span class="bg-white/20 px-2 py-1 rounded">{{ $stats['etudiants']['nouveaux_ce_mois'] }} {{ $isFrench ? 'ce mois' : 'this month' }}</span>
                </div>
            </div>

            <!-- Revenus -->
            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-coins text-4xl opacity-80"></i>
                    <span class="text-sm bg-white/20 px-3 py-1 rounded-full">FCFA</span>
                </div>
                <p class="text-3xl font-bold mb-1">{{ number_format($stats['paiements']['total_encaisse'], 0, ',', ' ') }}</p>
                <p class="text-yellow-100 text-sm">{{ $isFrench ? 'Revenus Total' : 'Total Revenue' }}</p>
                <div class="mt-3 text-xs">
                    <span class="bg-white/20 px-2 py-1 rounded">{{ number_format($stats['paiements']['encaisse_ce_mois'], 0, ',', ' ') }} {{ $isFrench ? 'ce mois' : 'this month' }}</span>
                </div>
            </div>

            <!-- Taux de Validation -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-check-circle text-4xl opacity-80"></i>
                    <span class="text-sm bg-white/20 px-3 py-1 rounded-full">%</span>
                </div>
                <p class="text-3xl font-bold mb-1">{{ $stats['tendances']['taux_validation'] }}%</p>
                <p class="text-green-100 text-sm">{{ $isFrench ? 'Taux de Validation' : 'Validation Rate' }}</p>
                <div class="mt-3 text-xs">
                    <span class="bg-white/20 px-2 py-1 rounded">{{ $stats['etudiants']['valides'] }} {{ $isFrench ? 'validés' : 'validated' }}</span>
                </div>
            </div>

            <!-- Parrainage -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-handshake text-4xl opacity-80"></i>
                    <span class="text-sm bg-white/20 px-3 py-1 rounded-full">{{ $isFrench ? 'Points' : 'Points' }}</span>
                </div>
                <p class="text-3xl font-bold mb-1">{{ number_format($stats['parrainage']['total_filleuls']) }}</p>
                <p class="text-purple-100 text-sm">{{ $isFrench ? 'Filleuls Total' : 'Total Referrals' }}</p>
                <div class="mt-3 text-xs">
                    <span class="bg-white/20 px-2 py-1 rounded">{{ $stats['parrainage']['total_parrains'] }} {{ $isFrench ? 'parrains' : 'sponsors' }}</span>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Répartition par Entité -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-building text-blue-600 mr-2"></i>
                    {{ $isFrench ? 'Répartition par Entité' : 'Distribution by Entity' }}
                </h3>
                <canvas id="entiteChart" class="max-h-80"></canvas>
            </div>

            <!-- Évolution des Inscriptions -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-line text-yellow-600 mr-2"></i>
                    {{ $isFrench ? 'Inscriptions (7 derniers jours)' : 'Registrations (Last 7 days)' }}
                </h3>
                <canvas id="inscriptionsChart" class="max-h-80"></canvas>
            </div>

            <!-- Modes de Paiement -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-wallet text-green-600 mr-2"></i>
                    {{ $isFrench ? 'Modes de Paiement' : 'Payment Methods' }}
                </h3>
                <canvas id="paiementChart" class="max-h-80"></canvas>
            </div>

            <!-- Évolution des Paiements -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-money-bill-trend-up text-purple-600 mr-2"></i>
                    {{ $isFrench ? 'Revenus (7 derniers jours)' : 'Revenue (Last 7 days)' }}
                </h3>
                <canvas id="revenusChart" class="max-h-80"></canvas>
            </div>
        </div>

        <!-- Statut des Étudiants -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-tasks text-blue-600 mr-2"></i>
                {{ $isFrench ? 'Statut des Étudiants' : 'Student Status' }}
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="text-center p-4 bg-yellow-50 rounded-lg border-2 border-yellow-200">
                    <p class="text-3xl font-bold text-yellow-600">{{ $stats['etudiants']['en_attente'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $isFrench ? 'En Attente' : 'Pending' }}</p>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg border-2 border-green-200">
                    <p class="text-3xl font-bold text-green-600">{{ $stats['etudiants']['valides'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $isFrench ? 'Validés' : 'Validated' }}</p>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg border-2 border-blue-200">
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['etudiants']['en_cours'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $isFrench ? 'En Cours' : 'In Progress' }}</p>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg border-2 border-purple-200">
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['etudiants']['termines'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $isFrench ? 'Terminés' : 'Completed' }}</p>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg border-2 border-gray-200">
                    <p class="text-3xl font-bold text-gray-600">{{ $stats['etudiants']['actifs'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $isFrench ? 'Actifs' : 'Active' }}</p>
                </div>
                <div class="text-center p-4 bg-indigo-50 rounded-lg border-2 border-indigo-200">
                    <p class="text-3xl font-bold text-indigo-600">{{ $stats['paiements']['nombre_paiements'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $isFrench ? 'Paiements' : 'Payments' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Répartition par Entité
    const entiteCtx = document.getElementById('entiteChart').getContext('2d');
    new Chart(entiteCtx, {
        type: 'doughnut',
        data: {
            labels: ['{{ $isFrench ? "Centre Formation" : "Training Center" }}', '{{ $isFrench ? "Auto-École" : "Driving School" }}', '{{ $isFrench ? "Coopérative" : "Cooperative" }}'],
            datasets: [{
                data: [
                    {{ $stats['etudiants']['centre_formation']['total'] }},
                    {{ $stats['etudiants']['auto_ecole']['total'] }},
                    {{ $stats['etudiants']['cooperative']['total'] }}
                ],
                backgroundColor: ['#3B82F6', '#EAB308', '#10B981'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Inscriptions
    const inscriptionsCtx = document.getElementById('inscriptionsChart').getContext('2d');
    new Chart(inscriptionsCtx, {
        type: 'line',
        data: {
            labels: @json($stats['tendances']['inscriptions_7_derniers_jours']->pluck('jour')),
            datasets: [{
                label: '{{ $isFrench ? "Inscriptions" : "Registrations" }}',
                data: @json($stats['tendances']['inscriptions_7_derniers_jours']->pluck('total')),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // Modes de Paiement
    const paiementCtx = document.getElementById('paiementChart').getContext('2d');
    new Chart(paiementCtx, {
        type: 'pie',
        data: {
            labels: @json($stats['paiements']['par_mode']->pluck('mode_paiement')),
            datasets: [{
                data: @json($stats['paiements']['par_mode']->pluck('total')),
                backgroundColor: ['#3B82F6', '#EAB308', '#10B981', '#8B5CF6', '#F59E0B']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Revenus
    const revenusCtx = document.getElementById('revenusChart').getContext('2d');
    new Chart(revenusCtx, {
        type: 'bar',
        data: {
            labels: @json($stats['tendances']['paiements_7_derniers_jours']->pluck('jour')),
            datasets: [{
                label: 'FCFA',
                data: @json($stats['tendances']['paiements_7_derniers_jours']->pluck('total')),
                backgroundColor: '#EAB308',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endsection

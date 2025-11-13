@extends('layouts.admin')

@section('title', $isFrench ? 'Évolution Temporelle' : 'Time Evolution')

@section('page-content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-yellow-50">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-yellow-500 mb-2">
                        {{ $isFrench ? '📊 Évolution Temporelle' : '📊 Time Evolution' }}
                    </h1>
                    <p class="text-gray-600">{{ $isFrench ? 'Analyse des tendances sur la période sélectionnée' : 'Trend analysis for selected period' }}</p>
                </div>
                <a href="{{ route('admin.cfpam.dashboard') }}" class="bg-white hover:bg-gray-100 text-gray-800 px-6 py-3 rounded-lg shadow-md transition w-full md:w-auto text-center">
                    <i class="fas fa-arrow-left mr-2"></i>{{ $isFrench ? 'Retour' : 'Back' }}
                </a>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <form method="GET" action="{{ route('admin.statistiques.evolution') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>{{ $isFrench ? 'Date Début' : 'Start Date' }}
                    </label>
                    <input type="date" name="date_debut" value="{{ $dateDebut }}" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt text-yellow-600 mr-2"></i>{{ $isFrench ? 'Date Fin' : 'End Date' }}
                    </label>
                    <input type="date" name="date_fin" value="{{ $dateFin }}" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-yellow-500 focus:ring focus:ring-yellow-200 transition">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-layer-group text-green-600 mr-2"></i>{{ $isFrench ? 'Grouper Par' : 'Group By' }}
                    </label>
                    <select name="group_by" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-green-500 focus:ring focus:ring-green-200 transition">
                        <option value="day" {{ $groupBy === 'day' ? 'selected' : '' }}>{{ $isFrench ? 'Jour' : 'Day' }}</option>
                        <option value="week" {{ $groupBy === 'week' ? 'selected' : '' }}>{{ $isFrench ? 'Semaine' : 'Week' }}</option>
                        <option value="month" {{ $groupBy === 'month' ? 'selected' : '' }}>{{ $isFrench ? 'Mois' : 'Month' }}</option>
                        <option value="year" {{ $groupBy === 'year' ? 'selected' : '' }}>{{ $isFrench ? 'Année' : 'Year' }}</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-yellow-500 hover:from-blue-700 hover:to-yellow-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition transform hover:scale-105">
                        <i class="fas fa-filter mr-2"></i>{{ $isFrench ? 'Filtrer' : 'Filter' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Graphiques d'Évolution -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Inscriptions -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user-plus text-blue-600 mr-2"></i>
                    {{ $isFrench ? 'Évolution des Inscriptions' : 'Registration Evolution' }}
                </h3>
                <canvas id="inscriptionsEvolutionChart" class="max-h-80"></canvas>
                <div class="mt-4 text-center">
                    <span class="text-3xl font-bold text-blue-600">{{ $evolution['inscriptions']->sum('total') }}</span>
                    <p class="text-sm text-gray-600">{{ $isFrench ? 'Total Inscriptions' : 'Total Registrations' }}</p>
                </div>
            </div>

            <!-- Paiements -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-coins text-yellow-600 mr-2"></i>
                    {{ $isFrench ? 'Évolution des Revenus' : 'Revenue Evolution' }}
                </h3>
                <canvas id="paiementsEvolutionChart" class="max-h-80"></canvas>
                <div class="mt-4 text-center">
                    <span class="text-3xl font-bold text-yellow-600">{{ number_format($evolution['paiements']->sum('total'), 0, ',', ' ') }}</span>
                    <p class="text-sm text-gray-600">FCFA {{ $isFrench ? 'Total' : 'Total' }}</p>
                </div>
            </div>

            <!-- Validations -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    {{ $isFrench ? 'Évolution des Validations' : 'Validation Evolution' }}
                </h3>
                <canvas id="validationsEvolutionChart" class="max-h-80"></canvas>
                <div class="mt-4 text-center">
                    <span class="text-3xl font-bold text-green-600">{{ $evolution['validations']->sum('total') }}</span>
                    <p class="text-sm text-gray-600">{{ $isFrench ? 'Total Validations' : 'Total Validations' }}</p>
                </div>
            </div>

            <!-- Graphique Combiné -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-line text-purple-600 mr-2"></i>
                    {{ $isFrench ? 'Vue Combinée' : 'Combined View' }}
                </h3>
                <canvas id="combineChart" class="max-h-80"></canvas>
            </div>
        </div>

        <!-- Tableaux de Données -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Inscriptions -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-table text-blue-600 mr-2"></i>
                    {{ $isFrench ? 'Détails Inscriptions' : 'Registration Details' }}
                </h3>
                <div class="max-h-96 overflow-y-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-blue-50 sticky top-0">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-700">{{ $isFrench ? 'Période' : 'Period' }}</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-700">{{ $isFrench ? 'Total' : 'Total' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($evolution['inscriptions'] as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-800">{{ $item->periode }}</td>
                                <td class="px-4 py-2 text-sm font-semibold text-right text-blue-600">{{ $item->total }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Paiements -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-table text-yellow-600 mr-2"></i>
                    {{ $isFrench ? 'Détails Paiements' : 'Payment Details' }}
                </h3>
                <div class="max-h-96 overflow-y-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-yellow-50 sticky top-0">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-700">{{ $isFrench ? 'Période' : 'Period' }}</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-700">FCFA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($evolution['paiements'] as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-800">{{ $item->periode }}</td>
                                <td class="px-4 py-2 text-sm font-semibold text-right text-yellow-600">{{ number_format($item->total, 0, ',', ' ') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Validations -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-table text-green-600 mr-2"></i>
                    {{ $isFrench ? 'Détails Validations' : 'Validation Details' }}
                </h3>
                <div class="max-h-96 overflow-y-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-green-50 sticky top-0">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-700">{{ $isFrench ? 'Période' : 'Period' }}</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-700">{{ $isFrench ? 'Total' : 'Total' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($evolution['validations'] as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-800">{{ $item->periode }}</td>
                                <td class="px-4 py-2 text-sm font-semibold text-right text-green-600">{{ $item->total }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const periodes = @json($evolution['inscriptions']->pluck('periode'));

    // Inscriptions
    new Chart(document.getElementById('inscriptionsEvolutionChart'), {
        type: 'line',
        data: {
            labels: periodes,
            datasets: [{
                label: '{{ $isFrench ? "Inscriptions" : "Registrations" }}',
                data: @json($evolution['inscriptions']->pluck('total')),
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

    // Paiements
    new Chart(document.getElementById('paiementsEvolutionChart'), {
        type: 'bar',
        data: {
            labels: @json($evolution['paiements']->pluck('periode')),
            datasets: [{
                label: 'FCFA',
                data: @json($evolution['paiements']->pluck('total')),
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

    // Validations
    new Chart(document.getElementById('validationsEvolutionChart'), {
        type: 'line',
        data: {
            labels: @json($evolution['validations']->pluck('periode')),
            datasets: [{
                label: '{{ $isFrench ? "Validations" : "Validations" }}',
                data: @json($evolution['validations']->pluck('total')),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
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

    // Combiné
    new Chart(document.getElementById('combineChart'), {
        type: 'line',
        data: {
            labels: periodes,
            datasets: [
                {
                    label: '{{ $isFrench ? "Inscriptions" : "Registrations" }}',
                    data: @json($evolution['inscriptions']->pluck('total')),
                    borderColor: '#3B82F6',
                    tension: 0.4
                },
                {
                    label: '{{ $isFrench ? "Validations" : "Validations" }}',
                    data: @json($evolution['validations']->pluck('total')),
                    borderColor: '#10B981',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } }
        }
    });
});
</script>
@endsection

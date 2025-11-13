@extends('layouts.admin')

@section('title', $isFrench ? 'Rapport des Paiements' : 'Payment Report')
@section('page-title', $isFrench ? 'Rapport des Paiements' : 'Payment Report')

@section('page-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $isFrench ? 'Rapport des Paiements' : 'Payment Report' }}</h1>
                <p class="text-gray-600">{{ $isFrench ? 'Analyse détaillée des encaissements et paiements' : 'Detailed analysis of collections and payments' }}</p>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-3">
                <button onclick="exporterRapport()" class="btn-secondary">
                    <i class="fas fa-download mr-2"></i>
                    {{ $isFrench ? 'Exporter' : 'Export' }}
                </button>
                <button onclick="imprimerRapport()" class="btn-outline">
                    <i class="fas fa-print mr-2"></i>
                    {{ $isFrench ? 'Imprimer' : 'Print' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Date début' : 'Start Date' }}
                </label>
                <input type="date" name="date_debut" value="{{ $filters['date_debut'] ?? '' }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Date fin' : 'End Date' }}
                </label>
                <input type="date" name="date_fin" value="{{ $filters['date_fin'] ?? '' }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Période prédéfinie' : 'Predefined Period' }}
                </label>
                <select name="periode" onchange="setPeriode(this.value)" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ $isFrench ? 'Personnalisée' : 'Custom' }}</option>
                    <option value="today">{{ $isFrench ? 'Aujourd\'hui' : 'Today' }}</option>
                    <option value="week">{{ $isFrench ? 'Cette semaine' : 'This week' }}</option>
                    <option value="month">{{ $isFrench ? 'Ce mois' : 'This month' }}</option>
                    <option value="quarter">{{ $isFrench ? 'Ce trimestre' : 'This quarter' }}</option>
                    <option value="year">{{ $isFrench ? 'Cette année' : 'This year' }}</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">
                    <i class="fas fa-search mr-2"></i>
                    {{ $isFrench ? 'Générer' : 'Generate' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Statistiques principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="gradient-primary text-white p-3 rounded-lg">
                    <i class="fas fa-money-bill-wave text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Total Encaissé' : 'Total Collected' }}</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_encaisse']) }} F</p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="gradient-secondary text-white p-3 rounded-lg">
                    <i class="fas fa-receipt text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Nombre Paiements' : 'Number of Payments' }}</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['nombre_paiements'] }}</p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="bg-green-500 text-white p-3 rounded-lg">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Montant Moyen' : 'Average Amount' }}</p>
                    <p class="text-3xl font-bold text-gray-900">
                        {{ $stats['nombre_paiements'] > 0 ? number_format($stats['total_encaisse'] / $stats['nombre_paiements']) : 0 }} F
                    </p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="bg-purple-500 text-white p-3 rounded-lg">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Moyenne/Jour' : 'Daily Average' }}</p>
                    <p class="text-3xl font-bold text-gray-900">
                        @php
                            $jours = max(1, \Carbon\Carbon::parse($filters['date_debut'] ?? now()->startOfMonth())->diffInDays(\Carbon\Carbon::parse($filters['date_fin'] ?? now())));
                        @endphp
                        {{ number_format($stats['total_encaisse'] / $jours) }} F
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Répartition par mode de paiement -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                {{ $isFrench ? 'Répartition par Mode de Paiement' : 'Distribution by Payment Method' }}
            </h3>
            <div class="space-y-4">
                @foreach($stats['par_mode'] as $mode)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-4 h-4 rounded-full mr-3
                                @switch($mode->mode_paiement)
                                    @case('especes') bg-green-500
                                    @case('orange_money') bg-orange-500
                                    @case('mtn_money') bg-yellow-500
                                    @case('virement') bg-blue-500
                                    @default bg-gray-500
                                @endswitch">
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-700">
                                    @switch($mode->mode_paiement)
                                        @case('especes')
                                            {{ $isFrench ? 'Espèces' : 'Cash' }}
                                            @break
                                        @case('orange_money')
                                            Orange Money
                                            @break
                                        @case('mtn_money')
                                            MTN Money
                                            @break
                                        @case('virement')
                                            {{ $isFrench ? 'Virement' : 'Transfer' }}
                                            @break
                                        @default
                                            {{ ucfirst($mode->mode_paiement) }}
                                    @endswitch
                                </span>
                                <div class="text-xs text-gray-500">{{ $mode->nombre }} {{ $isFrench ? 'paiements' : 'payments' }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900">{{ number_format($mode->total) }} F</div>
                            <div class="text-xs text-gray-500">
                                {{ $stats['total_encaisse'] > 0 ? number_format(($mode->total / $stats['total_encaisse']) * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Répartition par type de frais -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                {{ $isFrench ? 'Répartition par Type de Frais' : 'Distribution by Fee Type' }}
            </h3>
            <div class="space-y-4">
                @foreach($stats['par_type_frais'] as $type)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                            <div>
                                <span class="text-sm font-medium text-gray-700 capitalize">
                                    @switch($type->type_frais)
                                        @case('admission')
                                            {{ $isFrench ? 'Admission' : 'Admission' }}
                                            @break
                                        @case('matiere_oeuvre')
                                            {{ $isFrench ? 'Matière d\'œuvre' : 'Materials' }}
                                            @break
                                        @case('scolarite')
                                            {{ $isFrench ? 'Scolarité' : 'Tuition' }}
                                            @break
                                        @case('examen')
                                            {{ $isFrench ? 'Examen' : 'Exam' }}
                                            @break
                                        @case('stage_soutenance')
                                            {{ $isFrench ? 'Stage & Soutenance' : 'Internship & Defense' }}
                                            @break
                                        @default
                                            {{ str_replace('_', ' ', $type->type_frais) }}
                                    @endswitch
                                </span>
                                <div class="text-xs text-gray-500">{{ $type->nombre }} {{ $isFrench ? 'paiements' : 'payments' }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900">{{ number_format($type->total) }} F</div>
                            <div class="text-xs text-gray-500">
                                {{ $stats['total_encaisse'] > 0 ? number_format(($type->total / $stats['total_encaisse']) * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Évolution quotidienne -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            {{ $isFrench ? 'Évolution Quotidienne' : 'Daily Evolution' }}
        </h3>
        <div class="space-y-3 max-h-96 overflow-y-auto">
            @foreach($stats['par_jour'] as $jour)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">
                            {{ \Carbon\Carbon::parse($jour->jour)->format('d/m/Y') }}
                        </span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                            <div class="bg-blue-500 h-2 rounded-full" 
                                 style="width: {{ $stats['total_encaisse'] > 0 ? ($jour->total / $stats['total_encaisse']) * 100 : 0 }}%">
                            </div>
                        </div>
                        <span class="text-lg font-bold text-gray-900 w-24 text-right">{{ number_format($jour->total) }} F</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Résumé exécutif -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            {{ $isFrench ? 'Résumé Exécutif' : 'Executive Summary' }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">
                    {{ $stats['par_mode']->where('mode_paiement', 'especes')->first()->total ?? 0 }} F
                </div>
                <div class="text-sm text-gray-600">{{ $isFrench ? 'Paiements en espèces' : 'Cash payments' }}</div>
            </div>
            
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">
                    {{ ($stats['par_mode']->where('mode_paiement', 'orange_money')->first()->total ?? 0) + ($stats['par_mode']->where('mode_paiement', 'mtn_money')->first()->total ?? 0) }} F
                </div>
                <div class="text-sm text-gray-600">{{ $isFrench ? 'Paiements mobiles' : 'Mobile payments' }}</div>
            </div>
            
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">
                    {{ $stats['par_mode']->where('mode_paiement', 'virement')->first()->total ?? 0 }} F
                </div>
                <div class="text-sm text-gray-600">{{ $isFrench ? 'Virements bancaires' : 'Bank transfers' }}</div>
            </div>
        </div>
    </div>
</div>
<br><br>
<script>
function setPeriode(periode) {
    const dateDebut = document.querySelector('input[name="date_debut"]');
    const dateFin = document.querySelector('input[name="date_fin"]');
    const today = new Date();
    
    switch(periode) {
        case 'today':
            dateDebut.value = today.toISOString().split('T')[0];
            dateFin.value = today.toISOString().split('T')[0];
            break;
        case 'week':
            const startOfWeek = new Date(today.setDate(today.getDate() - today.getDay()));
            const endOfWeek = new Date(today.setDate(today.getDate() - today.getDay() + 6));
            dateDebut.value = startOfWeek.toISOString().split('T')[0];
            dateFin.value = endOfWeek.toISOString().split('T')[0];
            break;
        case 'month':
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            dateDebut.value = startOfMonth.toISOString().split('T')[0];
            dateFin.value = endOfMonth.toISOString().split('T')[0];
            break;
        case 'quarter':
            const quarter = Math.floor((today.getMonth() + 3) / 3);
            const startOfQuarter = new Date(today.getFullYear(), (quarter - 1) * 3, 1);
            const endOfQuarter = new Date(today.getFullYear(), quarter * 3, 0);
            dateDebut.value = startOfQuarter.toISOString().split('T')[0];
            dateFin.value = endOfQuarter.toISOString().split('T')[0];
            break;
        case 'year':
            const startOfYear = new Date(today.getFullYear(), 0, 1);
            const endOfYear = new Date(today.getFullYear(), 11, 31);
            dateDebut.value = startOfYear.toISOString().split('T')[0];
            dateFin.value = endOfYear.toISOString().split('T')[0];
            break;
    }
}

function imprimerRapport() {
    window.print();
}
</script>
@endsection
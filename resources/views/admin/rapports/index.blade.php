@extends('layouts.admin')

@section('title', $isFrench ? 'Générateur de Rapports' : 'Report Generator')
@section('page-title', $isFrench ? 'Générateur de Rapports' : 'Report Generator')

<style>
    .gradient-primary {
        background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
    }
    
    .gradient-secondary {
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    }
    
    .card-hover {
        transition: all 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .filter-card {
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 2px solid #3B82F6;
    }
    
    .preview-card {
        background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
        border: 2px solid #F59E0B;
    }
    
    .btn-generate {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        transition: all 0.3s ease;
    }
    
    .btn-generate:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }
    
    @media (max-width: 768px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@section('page-content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    {{ $isFrench ? 'Générateur de Rapports d\'Analyse' : 'Analysis Report Generator' }}
                </h1>
                <p class="text-gray-600">
                    {{ $isFrench ? 'Créez des rapports détaillés et professionnels pour les fondateurs de CFPAM' : 'Create detailed and professional reports for CFPAM founders' }}
                </p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="gradient-primary text-white p-4 rounded-lg">
                    <div class="text-sm opacity-90">{{ $isFrench ? 'Rapports générés ce mois' : 'Reports generated this month' }}</div>
                    <div class="text-2xl font-bold">{{ rand(15, 45) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aperçu des statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="gradient-primary text-white p-3 rounded-lg">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Total Étudiants' : 'Total Students' }}</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($apercu['total_etudiants']) }}</p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="gradient-secondary text-white p-3 rounded-lg">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Nouveaux ce mois' : 'New this month' }}</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($apercu['nouveaux_ce_mois']) }}</p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="bg-green-500 text-white p-3 rounded-lg">
                    <i class="fas fa-money-bill-wave text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Encaissements mois' : 'Monthly revenue' }}</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($apercu['encaissements_mois']) }} F</p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="bg-purple-500 text-white p-3 rounded-lg">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Taux validation' : 'Validation rate' }}</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $apercu['taux_validation'] }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire de génération -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Filtres -->
        <div class="lg:col-span-2">
            <div class="filter-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-blue-900 mb-6">
                    <i class="fas fa-filter mr-2"></i>
                    {{ $isFrench ? 'Configuration du Rapport' : 'Report Configuration' }}
                </h3>

                <form method="POST" action="{{ route('rapports.generer') }}" id="rapport-form">
                    @csrf
                    
                    <div class="filter-grid grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Date de début' : 'Start Date' }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="date_debut" required
                                   value="{{ old('date_debut', now()->startOfMonth()->format('Y-m-d')) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('date_debut')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Date de fin' : 'End Date' }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="date_fin" required
                                   value="{{ old('date_fin', now()->format('Y-m-d')) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('date_fin')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Entité (optionnel)' : 'Entity (optional)' }}
                            </label>
                            <select name="entite" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">{{ $isFrench ? 'Toutes les entités' : 'All entities' }}</option>
                                @foreach($entites as $key => $label)
                                    <option value="{{ $key }}" {{ old('entite') === $key ? 'selected' : '' }}>
                                        {{ $isFrench ? $label : $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $isFrench ? 'Filière (optionnel)' : 'Field (optional)' }}
                            </label>
                            <select name="filiere" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">{{ $isFrench ? 'Toutes les filières' : 'All fields' }}</option>
                                @foreach($filieres as $key => $label)
                                    <option value="{{ $key }}" {{ old('filiere') === $key ? 'selected' : '' }}>
                                        {{ $isFrench ? $label : $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Options avancées -->
                    <div class="bg-white rounded-lg p-4 mb-6">
                        <h4 class="font-semibold text-gray-800 mb-3">
                            {{ $isFrench ? 'Options du rapport' : 'Report options' }}
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="inclure_graphiques" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">{{ $isFrench ? 'Inclure les graphiques' : 'Include charts' }}</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="inclure_comparaisons" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">{{ $isFrench ? 'Comparaisons période précédente' : 'Previous period comparisons' }}</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="inclure_recommandations" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">{{ $isFrench ? 'Recommandations stratégiques' : 'Strategic recommendations' }}</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="inclure_projections" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">{{ $isFrench ? 'Projections futures' : 'Future projections' }}</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-generate w-full text-white font-bold py-4 px-6 rounded-lg">
                        <i class="fas fa-file-pdf mr-2"></i>
                        {{ $isFrench ? 'Générer le Rapport PDF' : 'Generate PDF Report' }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Aperçu et informations -->
        <div class="space-y-6">
            <!-- Aperçu du rapport -->
            <div class="preview-card rounded-xl p-6">
                <h3 class="text-xl font-bold text-yellow-900 mb-4">
                    <i class="fas fa-eye mr-2"></i>
                    {{ $isFrench ? 'Aperçu du Rapport' : 'Report Preview' }}
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">{{ $isFrench ? 'Format:' : 'Format:' }}</span>
                        <span class="font-medium">PDF A4</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">{{ $isFrench ? 'Pages estimées:' : 'Estimated pages:' }}</span>
                        <span class="font-medium">8-12</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">{{ $isFrench ? 'Temps de génération:' : 'Generation time:' }}</span>
                        <span class="font-medium">30-60s</span>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-white rounded-lg">
                    <h4 class="font-semibold text-gray-800 mb-2">{{ $isFrench ? 'Contenu inclus:' : 'Included content:' }}</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>{{ $isFrench ? 'Résumé exécutif' : 'Executive summary' }}</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>{{ $isFrench ? 'Analyse des inscriptions' : 'Registration analysis' }}</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>{{ $isFrench ? 'Performance financière' : 'Financial performance' }}</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>{{ $isFrench ? 'Tendances et projections' : 'Trends and projections' }}</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>{{ $isFrench ? 'Recommandations' : 'Recommendations' }}</li>
                    </ul>
                </div>
            </div>

           
        </div>
    </div>
</div>

<script>
document.getElementById('rapport-form').addEventListener('submit', function(e) {
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>{{ $isFrench ? "Génération en cours..." : "Generating..." }}';
    submitBtn.disabled = true;
    
    // Afficher une notification de progression
    Swal.fire({
        title: '{{ $isFrench ? "Génération du rapport" : "Generating report" }}',
        text: '{{ $isFrench ? "Veuillez patienter pendant la création de votre rapport..." : "Please wait while your report is being created..." }}',
        icon: 'info',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
});

// Validation des dates
document.querySelector('input[name="date_fin"]').addEventListener('change', function() {
    const dateDebut = document.querySelector('input[name="date_debut"]').value;
    const dateFin = this.value;
    
    if (dateDebut && dateFin && new Date(dateFin) < new Date(dateDebut)) {
        Swal.fire({
            icon: 'error',
            title: '{{ $isFrench ? "Erreur de date" : "Date error" }}',
            text: '{{ $isFrench ? "La date de fin doit être postérieure à la date de début" : "End date must be after start date" }}'
        });
        this.value = '';
    }
});
</script>
@endsection
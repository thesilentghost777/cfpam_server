@extends('layouts.admin')

@section('title', $isFrench ? 'Nouveau Paiement' : 'New Payment')
@section('page-title', $isFrench ? 'Nouveau Paiement' : 'New Payment')

@section('page-content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $isFrench ? 'Enregistrer un Nouveau Paiement' : 'Record New Payment' }}</h1>
                <p class="text-gray-600">{{ $isFrench ? 'Saisissez les détails du paiement reçu' : 'Enter the details of the payment received' }}</p>
            </div>
            <a href="{{ route('admin.paiements.index') }}" class="btn-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                {{ $isFrench ? 'Retour' : 'Back' }}
            </a>
        </div>
    </div>

    <!-- Formulaire -->
    <form method="POST" action="{{ route('admin.paiements.store') }}" x-data="paiementForm()">
        @csrf
        
        <!-- Remplacer la section de recherche d'étudiant dans le formulaire -->
<div class="search-container">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $isFrench ? 'Rechercher un étudiant' : 'Search for a student' }} 
        <span class="text-red-500">*</span>
    </label>
    
    <div class="relative">
        <div class="relative">
            <input 
                type="text" 
                x-model="searchTerm" 
                @input.debounce.300ms="searchEtudiants()" 
                @focus="searchTerm.length >= 2 && searchResults.length > 0 ? showResults = true : null"
                placeholder="{{ $isFrench ? 'Nom, prénom, téléphone ou email...' : 'Name, phone or email...' }}"
                class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                autocomplete="off"
            >
            
            <!-- Icône de chargement -->
            <div x-show="isSearching" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            
            <!-- Icône de recherche -->
            <div x-show="!isSearching" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
        </div>
        
        <!-- Résultats de recherche -->
        <div 
            x-show="showResults && searchResults.length > 0" 
            x-transition
            class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-xl max-h-80 overflow-y-auto"
        >
            <template x-for="etudiant in searchResults" :key="etudiant.id">
                <div 
                    @click="selectEtudiant(etudiant)" 
                    class="p-4 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0 transition-colors"
                >
                    <div class="flex items-center">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                            <span x-text="etudiant.nom.charAt(0) + etudiant.prenoms.charAt(0)"></span>
                        </div>
                        <div class="ml-3 flex-1 min-w-0">
                            <div class="font-semibold text-gray-900 truncate" x-text="`${etudiant.nom} ${etudiant.prenoms}`"></div>
                            <div class="text-sm text-gray-600 flex items-center mt-1">
                                <i class="fas fa-phone text-xs mr-2"></i>
                                <span x-text="etudiant.numero_telephone"></span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1 flex items-center" x-show="etudiant.localisation">
                                <i class="fas fa-map-marker-alt text-xs mr-2"></i>
                                <span x-text="etudiant.localisation"></span>
                            </div>
                        </div>
                        <div class="ml-2">
                            <span 
                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                                :class="{
                                    'bg-blue-100 text-blue-800': etudiant.entite === 'centre_formation',
                                    'bg-yellow-100 text-yellow-800': etudiant.entite === 'auto_ecole',
                                    'bg-green-100 text-green-800': etudiant.entite === 'cooperative'
                                }"
                                x-text="etudiant.entite.replace('_', ' ').toUpperCase()"
                            ></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- Message aucun résultat -->
        <div 
            x-show="showResults && searchResults.length === 0 && searchTerm.length >= 2 && !isSearching" 
            class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg p-4"
        >
            <div class="text-center text-gray-500">
                <i class="fas fa-search text-2xl mb-2"></i>
                <p>{{ $isFrench ? 'Aucun étudiant trouvé' : 'No student found' }}</p>
                <p class="text-sm mt-1">{{ $isFrench ? 'Essayez un autre terme de recherche' : 'Try another search term' }}</p>
            </div>
        </div>
    </div>
    
    <!-- Champ caché pour l'ID -->
    <input type="hidden" name="etudiant_id" x-model="selectedEtudiant.id">
    
    @error('etudiant_id')
        <p class="mt-2 text-sm text-red-600">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $message }}
        </p>
    @enderror
    
    <!-- Aide -->
    <p class="mt-2 text-sm text-gray-500">
        <i class="fas fa-info-circle mr-1"></i>
        {{ $isFrench ? 'Tapez au moins 2 caractères pour rechercher' : 'Type at least 2 characters to search' }}
    </p>
</div>

<!-- Étudiant sélectionné -->
<div x-show="selectedEtudiant.id" x-transition class="mt-4 bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-200 rounded-lg p-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center flex-1">
            <div class="h-14 w-14 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-md">
                <span x-text="selectedEtudiant.nom ? selectedEtudiant.nom.charAt(0) + selectedEtudiant.prenoms.charAt(0) : ''"></span>
            </div>
            <div class="ml-4 flex-1 min-w-0">
                <div class="font-bold text-gray-900 text-lg" x-text="`${selectedEtudiant.nom} ${selectedEtudiant.prenoms}`"></div>
                <div class="text-sm text-gray-600 flex items-center mt-1">
                    <i class="fas fa-phone text-xs mr-2"></i>
                    <span x-text="selectedEtudiant.numero_telephone"></span>
                </div>
                <div class="text-xs text-gray-500 mt-1 flex items-center" x-show="selectedEtudiant.localisation">
                    <i class="fas fa-map-marker-alt text-xs mr-2"></i>
                    <span x-text="selectedEtudiant.localisation"></span>
                </div>
            </div>
        </div>
        <button 
            type="button" 
            @click="clearSelection()" 
            class="ml-4 text-red-600 hover:text-red-800 hover:bg-red-100 p-2 rounded-full transition-colors"
            title="{{ $isFrench ? 'Supprimer la sélection' : 'Clear selection' }}"
        >
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>
</div>

        <!-- Détails du paiement -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-credit-card mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Détails du Paiement' : 'Payment Details' }}
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Montant' : 'Amount' }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="montant" value="{{ old('montant') }}" required min="1" step="1"
                               class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-sm">F</span>
                        </div>
                    </div>
                    @error('montant')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Date du paiement' : 'Payment Date' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_paiement" value="{{ old('date_paiement', date('Y-m-d')) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('date_paiement')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Mode de paiement' : 'Payment Method' }} <span class="text-red-500">*</span>
                    </label>
                    <select name="mode_paiement" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ $isFrench ? 'Sélectionnez un mode' : 'Select a method' }}</option>
                        <option value="especes" {{ old('mode_paiement') === 'especes' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Espèces' : 'Cash' }}
                        </option>
                        <option value="orange_money" {{ old('mode_paiement') === 'orange_money' ? 'selected' : '' }}>
                            Orange Money
                        </option>
                        <option value="mtn_money" {{ old('mode_paiement') === 'mtn_money' ? 'selected' : '' }}>
                            MTN Money
                        </option>
                        <option value="virement" {{ old('mode_paiement') === 'virement' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Virement bancaire' : 'Bank transfer' }}
                        </option>
                        <option value="cheque" {{ old('mode_paiement') === 'cheque' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Chèque' : 'Check' }}
                        </option>
                    </select>
                    @error('mode_paiement')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Type de frais' : 'Fee Type' }} <span class="text-red-500">*</span>
                    </label>
                    <select name="type_frais" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ $isFrench ? 'Sélectionnez un type' : 'Select a type' }}</option>
                        <option value="admission" {{ old('type_frais') === 'admission' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Frais d\'admission' : 'Admission fees' }}
                        </option>
                        <option value="matiere_oeuvre" {{ old('type_frais') === 'matiere_oeuvre' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Matière d\'œuvre' : 'Materials' }}
                        </option>
                        <option value="scolarite" {{ old('type_frais') === 'scolarite' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Scolarité' : 'Tuition' }}
                        </option>
                        <option value="examen" {{ old('type_frais') === 'examen' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Frais d\'examen' : 'Exam fees' }}
                        </option>
                        <option value="stage_soutenance" {{ old('type_frais') === 'stage_soutenance' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Stage & Soutenance' : 'Internship & Defense' }}
                        </option>
                        <option value="toge_location" {{ old('type_frais') === 'toge_location' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Location toge' : 'Gown rental' }}
                        </option>
                        <option value="toge_achat" {{ old('type_frais') === 'toge_achat' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Achat toge' : 'Gown purchase' }}
                        </option>
                        <option value="autre" {{ old('type_frais') === 'autre' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Autre' : 'Other' }}
                        </option>
                    </select>
                    @error('type_frais')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Notes (optionnel)' : 'Notes (optional)' }}
                </label>
                <textarea name="notes" rows="3"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex justify-between">
                <a href="{{ route('admin.paiements.index') }}" class="btn-outline">
                    <i class="fas fa-times mr-2"></i>
                    {{ $isFrench ? 'Annuler' : 'Cancel' }}
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    {{ $isFrench ? 'Enregistrer le paiement' : 'Record Payment' }}
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function paiementForm() {
    return {
        searchTerm: '',
        searchResults: [],
        showResults: false,
        selectedEtudiant: @if($etudiant) {!! json_encode($etudiant) !!} @else {} @endif,
        isSearching: false,
        
        async searchEtudiants() {
            // Vérifier la longueur minimale
            if (this.searchTerm.length < 2) {
                this.searchResults = [];
                this.showResults = false;
                return;
            }
            
            // Éviter les requêtes multiples simultanées
            if (this.isSearching) return;
            
            this.isSearching = true;
            
            try {
                const url = '{{ route("admin.etudiants.search") }}';
                const response = await fetch(`${url}?q=${encodeURIComponent(this.searchTerm)}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                this.searchResults = Array.isArray(data) ? data : [];
                this.showResults = this.searchResults.length > 0;
            } catch (error) {
                console.error('=== ERREUR FRONTEND ===');
                console.error('Type:', error.name);
                console.error('Message:', error.message);
                console.error('Stack:', error.stack);
                
                this.searchResults = [];
                this.showResults = false;
                
                // Afficher une alerte à l'utilisateur avec plus de détails
                alert(`Erreur lors de la recherche:\n${error.message}\n\nConsultez la console (F12) et les logs Laravel pour plus de détails.`);
            } finally {
                this.isSearching = false;
            }
        },
        
        selectEtudiant(etudiant) {
            this.selectedEtudiant = etudiant;
            this.searchTerm = `${etudiant.nom} ${etudiant.prenoms}`;
            this.showResults = false;
            this.searchResults = [];
        },
        
        clearSelection() {
            this.selectedEtudiant = {};
            this.searchTerm = '';
            this.searchResults = [];
            this.showResults = false;
        },
        
        // Fermer les résultats en cliquant à l'extérieur
        closeResults(event) {
            if (!event.target.closest('.search-container')) {
                this.showResults = false;
            }
        }
    }
}

// Fermer les résultats en cliquant à l'extérieur
document.addEventListener('click', function(event) {
    const searchContainer = event.target.closest('.search-container');
    if (!searchContainer) {
        // Trouver l'instance Alpine et fermer les résultats
        const form = document.querySelector('[x-data]');
        if (form && form.__x) {
            form.__x.$data.showResults = false;
        }
    }
});
</script>
@endsection
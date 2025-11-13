@extends('layouts.admin')

@section('title', $isFrench ? 'Modifier Paiement' : 'Edit Payment')
@section('page-title', $isFrench ? 'Modifier Paiement' : 'Edit Payment')

@section('page-content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $isFrench ? 'Modifier le Paiement' : 'Edit Payment' }} #{{ $paiement->reference }}</h1>
                <p class="text-gray-600">{{ $isFrench ? 'Mise à jour des informations du paiement' : 'Update payment information' }}</p>
            </div>
            <a href="{{ route('admin.paiements.show', $paiement->id) }}" class="btn-outline">
                <i class="fas fa-arrow-left mr-2"></i>
                {{ $isFrench ? 'Retour' : 'Back' }}
            </a>
        </div>
    </div>

    <!-- Formulaire -->
    <form method="POST" action="{{ route('admin.paiements.update', $paiement->id) }}">
        @csrf
        @method('PUT')
        
        <!-- Informations de l'étudiant (lecture seule) -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-user mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Étudiant' : 'Student' }}
            </h3>
            
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <div class="flex items-center">
                    @if($paiement->etudiant->photo_path)
                        <img class="h-16 w-16 rounded-full object-cover" src="{{ Storage::url($paiement->etudiant->photo_path) }}" alt="">
                    @else
                        <div class="h-16 w-16 rounded-full gradient-primary flex items-center justify-center text-white text-xl font-bold">
                            {{ substr($paiement->etudiant->nom, 0, 1) }}{{ substr($paiement->etudiant->prenoms, 0, 1) }}
                        </div>
                    @endif
                    <div class="ml-4 flex-1">
                        <h4 class="text-lg font-semibold text-gray-900">{{ $paiement->etudiant->nom }} {{ $paiement->etudiant->prenoms }}</h4>
                        <p class="text-gray-600">{{ $paiement->etudiant->numero_telephone }} • {{ $paiement->etudiant->localisation }}</p>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @switch($paiement->etudiant->entite)
                                    @case('centre_formation') bg-blue-100 text-blue-800
                                    @case('auto_ecole') bg-yellow-100 text-yellow-800
                                    @default bg-green-100 text-green-800
                                @endswitch">
                                {{ ucfirst(str_replace('_', ' ', $paiement->etudiant->entite)) }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('admin.etudiants.show', $paiement->etudiant->id) }}" class="btn-outline">
                        <i class="fas fa-eye mr-2"></i>
                        {{ $isFrench ? 'Voir Profil' : 'View Profile' }}
                    </a>
                </div>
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
                        {{ $isFrench ? 'Référence' : 'Reference' }}
                    </label>
                    <input type="text" value="{{ $paiement->reference }}" disabled
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Numéro de reçu' : 'Receipt Number' }}
                    </label>
                    <input type="text" value="{{ $paiement->recu_numero }}" disabled
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $isFrench ? 'Montant' : 'Amount' }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="montant" value="{{ old('montant', $paiement->montant) }}" required min="1" step="1"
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
                    <input type="date" name="date_paiement" value="{{ old('date_paiement', $paiement->date_paiement) }}" required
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
                        <option value="especes" {{ old('mode_paiement', $paiement->mode_paiement) === 'especes' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Espèces' : 'Cash' }}
                        </option>
                        <option value="orange_money" {{ old('mode_paiement', $paiement->mode_paiement) === 'orange_money' ? 'selected' : '' }}>
                            Orange Money
                        </option>
                        <option value="mtn_money" {{ old('mode_paiement', $paiement->mode_paiement) === 'mtn_money' ? 'selected' : '' }}>
                            MTN Money
                        </option>
                        <option value="virement" {{ old('mode_paiement', $paiement->mode_paiement) === 'virement' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Virement bancaire' : 'Bank transfer' }}
                        </option>
                        <option value="cheque" {{ old('mode_paiement', $paiement->mode_paiement) === 'cheque' ? 'selected' : '' }}>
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
                        <option value="admission" {{ old('type_frais', $paiement->type_frais) === 'admission' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Frais d\'admission' : 'Admission fees' }}
                        </option>
                        <option value="matiere_oeuvre" {{ old('type_frais', $paiement->type_frais) === 'matiere_oeuvre' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Matière d\'œuvre' : 'Materials' }}
                        </option>
                        <option value="scolarite" {{ old('type_frais', $paiement->type_frais) === 'scolarite' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Scolarité' : 'Tuition' }}
                        </option>
                        <option value="examen" {{ old('type_frais', $paiement->type_frais) === 'examen' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Frais d\'examen' : 'Exam fees' }}
                        </option>
                        <option value="stage_soutenance" {{ old('type_frais', $paiement->type_frais) === 'stage_soutenance' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Stage & Soutenance' : 'Internship & Defense' }}
                        </option>
                        <option value="toge_location" {{ old('type_frais', $paiement->type_frais) === 'toge_location' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Location toge' : 'Gown rental' }}
                        </option>
                        <option value="toge_achat" {{ old('type_frais', $paiement->type_frais) === 'toge_achat' ? 'selected' : '' }}>
                            {{ $isFrench ? 'Achat toge' : 'Gown purchase' }}
                        </option>
                        <option value="autre" {{ old('type_frais', $paiement->type_frais) === 'autre' ? 'selected' : '' }}>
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
                    {{ $isFrench ? 'Notes' : 'Notes' }}
                </label>
                <textarea name="notes" rows="3"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes', $paiement->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Résumé financier -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">
                <i class="fas fa-calculator mr-2 text-blue-600"></i>
                {{ $isFrench ? 'Résumé Financier' : 'Financial Summary' }}
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <div class="text-sm text-gray-600">{{ $isFrench ? 'Montant requis' : 'Required Amount' }}</div>
                    <div class="text-2xl font-bold text-gray-900">{{ number_format($paiement->montant_requis) }} F</div>
                </div>
                
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-sm text-gray-600">{{ $isFrench ? 'Total payé' : 'Total Paid' }}</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format($paiement->montant_paye) }} F</div>
                </div>
                
                <div class="text-center p-4 {{ $paiement->montant_restant > 0 ? 'bg-red-50' : 'bg-green-50' }} rounded-lg">
                    <div class="text-sm text-gray-600">{{ $isFrench ? 'Reste à payer' : 'Remaining' }}</div>
                    <div class="text-2xl font-bold {{ $paiement->montant_restant > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ number_format($paiement->montant_restant) }} F
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex justify-between">
                <a href="{{ route('admin.paiements.show', $paiement->id) }}" class="btn-outline">
                    <i class="fas fa-times mr-2"></i>
                    {{ $isFrench ? 'Annuler' : 'Cancel' }}
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    {{ $isFrench ? 'Enregistrer les modifications' : 'Save Changes' }}
                </button>
            </div>
        </div>
    </form>
</div>
<br><br><br>
@endsection
@extends('layouts.admin')

@section('title', $isFrench ? 'Détails du Paiement' : 'Payment Details')
@section('page-title', $isFrench ? 'Détails du Paiement' : 'Payment Details')

@section('page-content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $isFrench ? 'Paiement' : 'Payment' }} #{{ $paiement->reference }}</h1>
                <p class="text-gray-600">{{ $isFrench ? 'Détails complets du paiement' : 'Complete payment details' }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.paiements.recu', $paiement->id) }}" class="btn-secondary">
                    <i class="fas fa-download mr-2"></i>
                    {{ $isFrench ? 'Télécharger Reçu' : 'Download Receipt' }}
                </a>
                <a href="{{ route('admin.paiements.edit', $paiement->id) }}" class="btn-outline">
                    <i class="fas fa-edit mr-2"></i>
                    {{ $isFrench ? 'Modifier' : 'Edit' }}
                </a>
                <a href="{{ route('admin.paiements.index') }}" class="btn-outline">
                    <i class="fas fa-arrow-left mr-2"></i>
                    {{ $isFrench ? 'Retour' : 'Back' }}
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations principales -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Détails du paiement -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-credit-card mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Informations du Paiement' : 'Payment Information' }}
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Référence' : 'Reference' }}</label>
                        <p class="text-lg font-medium text-gray-900">{{ $paiement->reference }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Numéro de reçu' : 'Receipt Number' }}</label>
                        <p class="text-lg font-medium text-gray-900">{{ $paiement->recu_numero }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Montant payé' : 'Amount Paid' }}</label>
                        <p class="text-3xl font-bold text-green-600">{{ number_format($paiement->montant) }} F</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Date du paiement' : 'Payment Date' }}</label>
                        <p class="text-lg font-medium text-gray-900">
                            {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Mode de paiement' : 'Payment Method' }}</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @switch($paiement->mode_paiement)
                                @case('especes') bg-green-100 text-green-800
                                @case('orange_money') bg-orange-100 text-orange-800
                                @case('mtn_money') bg-yellow-100 text-yellow-800
                                @case('virement') bg-blue-100 text-blue-800
                                @default bg-gray-100 text-gray-800
                            @endswitch">
                            @switch($paiement->mode_paiement)
                                @case('especes')
                                    <i class="fas fa-money-bill mr-2"></i>
                                    {{ $isFrench ? 'Espèces' : 'Cash' }}
                                    @break
                                @case('orange_money')
                                    <i class="fas fa-mobile-alt mr-2"></i>
                                    Orange Money
                                    @break
                                @case('mtn_money')
                                    <i class="fas fa-mobile-alt mr-2"></i>
                                    MTN Money
                                    @break
                                @case('virement')
                                    <i class="fas fa-university mr-2"></i>
                                    {{ $isFrench ? 'Virement' : 'Transfer' }}
                                    @break
                                @default
                                    <i class="fas fa-credit-card mr-2"></i>
                                    {{ ucfirst($paiement->mode_paiement) }}
                            @endswitch
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Type de frais' : 'Fee Type' }}</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800 capitalize">
                            {{ str_replace('_', ' ', $paiement->type_frais) }}
                        </span>
                    </div>
                </div>
                
                @if($paiement->notes)
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-500 mb-2">{{ $isFrench ? 'Notes' : 'Notes' }}</label>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700">{{ $paiement->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Informations de l'étudiant -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Informations de l\'Étudiant' : 'Student Information' }}
                </h3>
                
                <div class="flex items-center mb-6">
                    @if($paiement->etudiant->photo_path)
                        <img class="h-20 w-20 rounded-full object-cover" src="{{ Storage::url($paiement->etudiant->photo_path) }}" alt="">
                    @else
                        <div class="h-20 w-20 rounded-full gradient-primary flex items-center justify-center text-white text-2xl font-bold">
                            {{ substr($paiement->etudiant->nom, 0, 1) }}{{ substr($paiement->etudiant->prenoms, 0, 1) }}
                        </div>
                    @endif
                    <div class="ml-6">
                        <h4 class="text-xl font-semibold text-gray-900">
                            {{ $paiement->etudiant->nom }} {{ $paiement->etudiant->prenoms }}
                        </h4>
                        <p class="text-gray-600">{{ $paiement->etudiant->numero_telephone }}</p>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @switch($paiement->etudiant->entite)
                                    @case('centre_formation') bg-blue-100 text-blue-800
                                    @case('auto_ecole') bg-yellow-100 text-yellow-800
                                    @default bg-green-100 text-green-800
                                @endswitch">
                                @switch($paiement->etudiant->entite)
                                    @case('centre_formation')
                                        <i class="fas fa-school mr-2"></i>
                                        {{ $isFrench ? 'Centre Formation' : 'Training Center' }}
                                        @break
                                    @case('auto_ecole')
                                        <i class="fas fa-car mr-2"></i>
                                        {{ $isFrench ? 'Auto-école' : 'Driving School' }}
                                        @break
                                    @default
                                        <i class="fas fa-handshake mr-2"></i>
                                        {{ $isFrench ? 'Coopérative' : 'Cooperative' }}
                                @endswitch
                            </span>
                        </div>
                    </div>
                    <div class="ml-auto">
                        <a href="{{ route('admin.etudiants.show', $paiement->etudiant->id) }}" class="btn-outline">
                            <i class="fas fa-eye mr-2"></i>
                            {{ $isFrench ? 'Voir Profil' : 'View Profile' }}
                        </a>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Localisation' : 'Location' }}</label>
                        <p class="text-gray-900">{{ $paiement->etudiant->localisation }}</p>
                    </div>
                    @if($paiement->etudiant->email)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p class="text-gray-900">{{ $paiement->etudiant->email }}</p>
                        </div>
                    @endif
                    @if($paiement->etudiant->filiere)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Filière' : 'Field' }}</label>
                            <p class="text-gray-900 capitalize">{{ str_replace('_', ' ', $paiement->etudiant->filiere) }}</p>
                        </div>
                    @endif
                    @if($paiement->etudiant->type_permis)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Type de permis' : 'License Type' }}</label>
                            <p class="text-gray-900 uppercase">{{ $paiement->etudiant->type_permis }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Historique des paiements de l'étudiant -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-history mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Historique des Paiements' : 'Payment History' }}
                </h3>
                
                @php
                    $autresPaiements = $paiement->etudiant->paiements()->where('id', '!=', $paiement->id)->latest('date_paiement')->get();
                @endphp
                
                @if($autresPaiements->count() > 0)
                    <div class="space-y-3">
                        @foreach($autresPaiements as $autrePaiement)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $autrePaiement->reference }}</div>
                                        <div class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($autrePaiement->date_paiement)->format('d/m/Y') }} • 
                                            {{ ucfirst(str_replace('_', ' ', $autrePaiement->type_frais)) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-green-600">{{ number_format($autrePaiement->montant) }} F</div>
                                    <div class="text-xs text-gray-500">{{ ucfirst($autrePaiement->mode_paiement) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6">
                        <div class="text-gray-400 text-4xl mb-2">💳</div>
                        <p class="text-gray-500">{{ $isFrench ? 'Aucun autre paiement' : 'No other payments' }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Résumé financier -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    {{ $isFrench ? 'Résumé Financier' : 'Financial Summary' }}
                </h3>
                
                <div class="space-y-4">
                    <div class="text-center">
                        <div class="text-sm text-gray-600">{{ $isFrench ? 'Montant requis' : 'Required Amount' }}</div>
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($paiement->montant_requis) }} F</div>
                    </div>
                    
                    <div class="text-center">
                        <div class="text-sm text-gray-600">{{ $isFrench ? 'Total payé' : 'Total Paid' }}</div>
                        <div class="text-2xl font-bold text-green-600">{{ number_format($paiement->montant_paye) }} F</div>
                    </div>
                    
                    @if($paiement->montant_restant > 0)
                        <div class="text-center">
                            <div class="text-sm text-gray-600">{{ $isFrench ? 'Reste à payer' : 'Remaining' }}</div>
                            <div class="text-2xl font-bold text-red-600">{{ number_format($paiement->montant_restant) }} F</div>
                        </div>
                    @else
                        <div class="text-center p-3 bg-green-50 rounded-lg">
                            <div class="text-green-800 font-medium">
                                <i class="fas fa-check-circle mr-2"></i>
                                {{ $isFrench ? 'Paiement complet' : 'Payment Complete' }}
                            </div>
                        </div>
                    @endif
                    
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        @php
                            $pourcentage = $paiement->montant_requis > 0 ? ($paiement->montant_paye / $paiement->montant_requis) * 100 : 0;
                        @endphp
                        <div class="bg-green-500 h-3 rounded-full transition-all duration-300" style="width: {{ min(100, $pourcentage) }}%"></div>
                    </div>
                    <div class="text-center text-sm text-gray-600">
                        {{ number_format($pourcentage, 1) }}% {{ $isFrench ? 'payé' : 'paid' }}
                    </div>
                </div>
            </div>

            <!-- Informations système -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    {{ $isFrench ? 'Informations Système' : 'System Information' }}
                </h3>
                
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Enregistré par' : 'Recorded by' }}</label>
                        <p class="text-gray-900">{{ $paiement->enregistrePar->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Date d\'enregistrement' : 'Record Date' }}</label>
                        <p class="text-gray-900">{{ $paiement->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($paiement->updated_at != $paiement->created_at)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Dernière modification' : 'Last Modified' }}</label>
                            <p class="text-gray-900">{{ $paiement->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    {{ $isFrench ? 'Actions' : 'Actions' }}
                </h3>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.paiements.recu', $paiement->id) }}" class="w-full btn-primary text-center">
                        <i class="fas fa-download mr-2"></i>
                        {{ $isFrench ? 'Télécharger Reçu' : 'Download Receipt' }}
                    </a>
                    <a href="{{ route('admin.paiements.edit', $paiement->id) }}" class="w-full btn-outline text-center">
                        <i class="fas fa-edit mr-2"></i>
                        {{ $isFrench ? 'Modifier' : 'Edit' }}
                    </a>
                    <a href="{{ route('admin.paiements.create', ['etudiant_id' => $paiement->etudiant->id]) }}" class="w-full btn-secondary text-center">
                        <i class="fas fa-plus mr-2"></i>
                        {{ $isFrench ? 'Nouveau Paiement' : 'New Payment' }}
                    </a>
                </div>
                
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <form method="POST" action="{{ route('admin.paiements.destroy', $paiement->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full text-red-600 hover:text-red-800 text-sm font-medium"
                                onclick="return confirm('{{ $isFrench ? 'Supprimer ce paiement ?' : 'Delete this payment?' }}')">
                            <i class="fas fa-trash mr-2"></i>
                            {{ $isFrench ? 'Supprimer le paiement' : 'Delete Payment' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
@endsection
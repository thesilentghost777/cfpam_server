@extends('layouts.admin')

@section('title', $etudiant->nom . ' ' . $etudiant->prenoms)
@section('page-title', $isFrench ? 'Profil Étudiant' : 'Student Profile')

@section('page-content')
<div class="space-y-6">
    <!-- Header avec photo et infos principales -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="gradient-primary h-32"></div>
        <div class="px-6 pb-6">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between -mt-16">
                <div class="flex items-end">
                    <div class="relative">
                        @if($etudiant->photo_path)
                            <img class="h-32 w-32 rounded-xl object-cover border-4 border-white shadow-lg" 
                                 src="{{ Storage::url($etudiant->photo_path) }}" alt="">
                        @else
                            <div class="h-32 w-32 rounded-xl border-4 border-white shadow-lg gradient-secondary flex items-center justify-center text-white text-4xl font-bold">
                                {{ substr($etudiant->nom, 0, 1) }}{{ substr($etudiant->prenoms, 0, 1) }}
                            </div>
                        @endif
                        <div class="absolute -bottom-2 -right-2">
                            @switch($etudiant->statut)
                                @case('valide')
                                    <div class="bg-green-500 text-white p-2 rounded-full">
                                        <i class="fas fa-check text-sm"></i>
                                    </div>
                                    @break
                                @case('en_attente')
                                    <div class="bg-yellow-500 text-white p-2 rounded-full">
                                        <i class="fas fa-clock text-sm"></i>
                                    </div>
                                    @break
                                @case('en_cours')
                                    <div class="bg-blue-500 text-white p-2 rounded-full">
                                        <i class="fas fa-play text-sm"></i>
                                    </div>
                                    @break
                                @case('termine')
                                    <div class="bg-purple-500 text-white p-2 rounded-full">
                                        <i class="fas fa-graduation-cap text-sm"></i>
                                    </div>
                                    @break
                                @default
                                    <div class="bg-red-500 text-white p-2 rounded-full">
                                        <i class="fas fa-times text-sm"></i>
                                    </div>
                            @endswitch
                        </div>
                    </div>
                    <div class="ml-6 pb-4">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $etudiant->nom }} {{ $etudiant->prenoms }}</h1>
                        <p class="text-lg text-gray-600">{{ $etudiant->age }} {{ $isFrench ? 'ans' : 'years old' }} • {{ $etudiant->localisation }}</p>
                        <div class="flex items-center mt-2 space-x-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @switch($etudiant->entite)
                                    @case('centre_formation') bg-blue-100 text-blue-800
                                    @case('auto_ecole') bg-yellow-100 text-yellow-800
                                    @default bg-green-100 text-green-800
                                @endswitch">
                                @switch($etudiant->entite)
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
                            @if($etudiant->parrain)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-user-friends mr-2"></i>
                                    {{ $isFrench ? 'Parrainé' : 'Sponsored' }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-4 md:mt-0 flex space-x-3">
                    @if($etudiant->statut === 'en_attente')
                        <form method="POST" action="{{ route('admin.etudiants.valider', $etudiant->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="btn-secondary" 
                                    onclick="return confirm('{{ $isFrench ? 'Valider cette inscription ?' : 'Validate this registration?' }}')">
                                <i class="fas fa-check mr-2"></i>
                                {{ $isFrench ? 'Valider' : 'Validate' }}
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.etudiants.edit', $etudiant->id) }}" class="btn-outline">
                        <i class="fas fa-edit mr-2"></i>
                        {{ $isFrench ? 'Modifier' : 'Edit' }}
                    </a>
                    <a href="{{ route('admin.paiements.create', ['etudiant_id' => $etudiant->id]) }}" class="btn-primary">
                        <i class="fas fa-plus mr-2"></i>
                        {{ $isFrench ? 'Nouveau Paiement' : 'New Payment' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations personnelles -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informations de base -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Informations Personnelles' : 'Personal Information' }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Nom complet' : 'Full name' }}</label>
                        <p class="text-lg font-medium text-gray-900">{{ $etudiant->nom }} {{ $etudiant->prenoms }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Âge' : 'Age' }}</label>
                        <p class="text-lg font-medium text-gray-900">{{ $etudiant->age }} {{ $isFrench ? 'ans' : 'years old' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Téléphone' : 'Phone' }}</label>
                        <p class="text-lg font-medium text-gray-900">{{ $etudiant->numero_telephone }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Email</label>
                        <p class="text-lg font-medium text-gray-900">{{ $etudiant->email ?: ($isFrench ? 'Non renseigné' : 'Not provided') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Localisation' : 'Location' }}</label>
                        <p class="text-lg font-medium text-gray-900">{{ $etudiant->localisation }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Niveau scolaire' : 'Education level' }}</label>
                        <p class="text-lg font-medium text-gray-900">{{ $etudiant->niveau_scolaire ?: ($isFrench ? 'Non renseigné' : 'Not provided') }}</p>
                    </div>
                </div>
            </div>

            <!-- Formation -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Formation' : 'Training' }}
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($etudiant->entite === 'centre_formation')
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Filière' : 'Field' }}</label>
                            <p class="text-lg font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $etudiant->filiere) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Sous-filière' : 'Sub-field' }}</label>
                            <p class="text-lg font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $etudiant->sous_filiere ?: ($isFrench ? 'Non spécifiée' : 'Not specified')) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Diplôme visé' : 'Target diploma' }}</label>
                            <p class="text-lg font-medium text-gray-900 uppercase">{{ $etudiant->diplome }}</p>
                        </div>
                    @elseif($etudiant->entite === 'auto_ecole')
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ $isFrench ? 'Type de permis' : 'License type' }}</label>
                            <p class="text-lg font-medium text-gray-900 uppercase">{{ $etudiant->type_permis }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Dates importantes -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-calendar mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Dates Importantes' : 'Important Dates' }}
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-600">{{ $isFrench ? 'Inscription' : 'Registration' }}</span>
                        <span class="font-medium text-gray-900">
                            {{ $etudiant->date_inscription ? \Carbon\Carbon::parse($etudiant->date_inscription)->format('d/m/Y') : ($isFrench ? 'Non définie' : 'Not set') }}
                        </span>
                    </div>
                    @if($etudiant->date_validation)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">{{ $isFrench ? 'Validation' : 'Validation' }}</span>
                            <span class="font-medium text-green-600">
                                {{ \Carbon\Carbon::parse($etudiant->date_validation)->format('d/m/Y') }}
                            </span>
                        </div>
                    @endif
                    @if($etudiant->date_debut_formation)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">{{ $isFrench ? 'Début formation' : 'Training start' }}</span>
                            <span class="font-medium text-blue-600">
                                {{ \Carbon\Carbon::parse($etudiant->date_debut_formation)->format('d/m/Y') }}
                            </span>
                        </div>
                    @endif
                    @if($etudiant->date_fin_formation)
                        <div class="flex items-center justify-between py-2">
                            <span class="text-gray-600">{{ $isFrench ? 'Fin formation' : 'Training end' }}</span>
                            <span class="font-medium text-purple-600">
                                {{ \Carbon\Carbon::parse($etudiant->date_fin_formation)->format('d/m/Y') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Parrainage et filleuls -->
            @if($etudiant->parrain || $etudiant->filleuls->count() > 0)
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-user-friends mr-2 text-blue-600"></i>
                        {{ $isFrench ? 'Parrainage' : 'Sponsorship' }}
                    </h3>
                    
                    @if($etudiant->parrain)
                        <div class="mb-4 p-4 bg-purple-50 rounded-lg">
                            <h4 class="font-medium text-purple-900 mb-2">{{ $isFrench ? 'Parrainé par' : 'Sponsored by' }}</h4>
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full gradient-primary flex items-center justify-center text-white font-medium mr-3">
                                    {{ substr($etudiant->parrain->nom, 0, 1) }}{{ substr($etudiant->parrain->prenoms, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $etudiant->parrain->nom }} {{ $etudiant->parrain->prenoms }}</p>
                                    <p class="text-sm text-gray-600">{{ $etudiant->parrain->numero_telephone }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($etudiant->filleuls->count() > 0)
                        <div class="p-4 bg-green-50 rounded-lg">
                            <h4 class="font-medium text-green-900 mb-2">
                                {{ $isFrench ? 'Filleuls' : 'Referrals' }} ({{ $etudiant->filleuls->count() }})
                            </h4>
                            <div class="space-y-2">
                                @foreach($etudiant->filleuls as $filleul)
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full gradient-secondary flex items-center justify-center text-white text-sm font-medium mr-3">
                                            {{ substr($filleul->nom, 0, 1) }}{{ substr($filleul->prenoms, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $filleul->nom }} {{ $filleul->prenoms }}</p>
                                            <p class="text-xs text-gray-600">{{ $filleul->numero_telephone }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-4 flex items-center justify-between text-sm">
                        <span class="text-gray-600">{{ $isFrench ? 'Points de fidélité' : 'Loyalty points' }}</span>
                        <span class="font-bold text-yellow-600">{{ $etudiant->points_fidelite }} points</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Statut et actions -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $isFrench ? 'Statut' : 'Status' }}</h3>
                <div class="text-center">
                    <div class="inline-flex items-center px-4 py-2 rounded-full text-lg font-medium mb-4
                        @switch($etudiant->statut)
                            @case('en_attente') bg-yellow-100 text-yellow-800
                            @case('valide') bg-green-100 text-green-800
                            @case('en_cours') bg-blue-100 text-blue-800
                            @case('termine') bg-purple-100 text-purple-800
                            @default bg-red-100 text-red-800
                        @endswitch">
                        @switch($etudiant->statut)
                            @case('en_attente')
                                <i class="fas fa-clock mr-2"></i>
                                {{ $isFrench ? 'En attente' : 'Pending' }}
                                @break
                            @case('valide')
                                <i class="fas fa-check mr-2"></i>
                                {{ $isFrench ? 'Validé' : 'Validated' }}
                                @break
                            @case('en_cours')
                                <i class="fas fa-play mr-2"></i>
                                {{ $isFrench ? 'En cours' : 'In progress' }}
                                @break
                            @case('termine')
                                <i class="fas fa-graduation-cap mr-2"></i>
                                {{ $isFrench ? 'Terminé' : 'Completed' }}
                                @break
                            @default
                                <i class="fas fa-times mr-2"></i>
                                {{ $isFrench ? 'Abandonné' : 'Dropped' }}
                        @endswitch
                    </div>
                    
                    @if($etudiant->validateur)
                        <p class="text-sm text-gray-600">
                            {{ $isFrench ? 'Validé par' : 'Validated by' }} <strong>{{ $etudiant->validateur->name }}</strong>
                        </p>
                    @endif
                </div>

                <div class="mt-6 space-y-2">
                    <form method="POST" action="{{ route('admin.etudiants.toggle-actif', $etudiant->id) }}">
                        @csrf
                        <button type="submit" class="w-full {{ $etudiant->actif ? 'btn-outline text-red-600 border-red-600 hover:bg-red-600' : 'btn-primary' }}">
                            <i class="fas fa-{{ $etudiant->actif ? 'ban' : 'check-circle' }} mr-2"></i>
                            {{ $etudiant->actif ? ($isFrench ? 'Désactiver' : 'Deactivate') : ($isFrench ? 'Activer' : 'Activate') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Résumé paiements -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-credit-card mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Résumé Paiements' : 'Payment Summary' }}
                </h3>
                @php
                    $totalPaye = $etudiant->paiements->sum('montant');
                    $dernierPaiement = $etudiant->paiements->last();
                    $montantRequis = $dernierPaiement ? $dernierPaiement->montant_requis : 0;
                    $montantRestant = $dernierPaiement ? $dernierPaiement->montant_restant : $montantRequis;
                    $pourcentagePaye = $montantRequis > 0 ? ($totalPaye / $montantRequis) * 100 : 0;
                @endphp
                
                <div class="space-y-4">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600">{{ number_format($totalPaye) }} F</div>
                        <div class="text-sm text-gray-600">{{ $isFrench ? 'Total payé' : 'Total paid' }}</div>
                    </div>
                    
                    @if($montantRestant > 0)
                        <div class="text-center">
                            <div class="text-2xl font-bold text-red-600">{{ number_format($montantRestant) }} F</div>
                            <div class="text-sm text-gray-600">{{ $isFrench ? 'Reste à payer' : 'Remaining' }}</div>
                        </div>
                    @endif
                    
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full transition-all duration-300" style="width: {{ min(100, $pourcentagePaye) }}%"></div>
                    </div>
                    <div class="text-center text-sm text-gray-600">
                        {{ number_format($pourcentagePaye, 1) }}% {{ $isFrench ? 'payé' : 'paid' }}
                    </div>
                    
                    <div class="pt-4 border-t border-gray-200">
                        <div class="text-sm text-gray-600 mb-2">{{ $isFrench ? 'Nombre de paiements' : 'Number of payments' }}</div>
                        <div class="text-lg font-bold text-gray-900">{{ $etudiant->paiements->count() }}</div>
                    </div>
                </div>
            </div>

           
        </div>
    </div>

    <!-- Historique des paiements -->
    @if($etudiant->paiements->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-history mr-2 text-blue-600"></i>
                    {{ $isFrench ? 'Historique des Paiements' : 'Payment History' }}
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Date' : 'Date' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Montant' : 'Amount' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Mode' : 'Method' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Type' : 'Type' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Reçu' : 'Receipt' }}
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Actions' : 'Actions' }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($etudiant->paiements->sortByDesc('date_paiement') as $paiement)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-lg font-bold text-green-600">{{ number_format($paiement->montant) }} F</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                        {{ str_replace('_', ' ', $paiement->mode_paiement) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 capitalize">
                                        {{ str_replace('_', ' ', $paiement->type_frais) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $paiement->recu_numero }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('admin.paiements.show', $paiement->id) }}" 
                                           class="text-blue-600 hover:text-blue-900" title="{{ $isFrench ? 'Voir' : 'View' }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.paiements.recu', $paiement->id) }}" 
                                           class="text-green-600 hover:text-green-900" title="{{ $isFrench ? 'Télécharger reçu' : 'Download receipt' }}">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
<br><br>
@endsection

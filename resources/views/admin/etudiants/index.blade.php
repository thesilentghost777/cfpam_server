@extends('layouts.admin')

@section('title', $isFrench ? 'Gestion des Étudiants' : 'Student Management')
@section('page-title', $isFrench ? 'Gestion des Étudiants' : 'Student Management')

@section('page-content')
<div class="space-y-6">
    <!-- Header avec actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $isFrench ? 'Liste des Étudiants' : 'Students List' }}</h1>
            <p class="text-gray-600">{{ $isFrench ? 'Gérez tous vos étudiants et leurs informations' : 'Manage all your students and their information' }}</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('admin.etudiants.create') }}" class="btn-primary">
                <i class="fas fa-plus mr-2"></i>
                {{ $isFrench ? 'Nouvel Étudiant' : 'New Student' }}
            </a>
            <a href="{{ route('admin.etudiants.en-attente') }}" class="btn-secondary">
                <i class="fas fa-clock mr-2"></i>
                {{ $isFrench ? 'En Attente' : 'Pending' }}
                @php $enAttente = \App\Models\Etudiant::where('statut', 'en_attente')->count(); @endphp
                @if($enAttente > 0)
                    <span class="ml-2 bg-white text-yellow-600 text-xs px-2 py-1 rounded-full">{{ $enAttente }}</span>
                @endif
            </a>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Recherche' : 'Search' }}
                </label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" 
                       placeholder="{{ $isFrench ? 'Nom, téléphone...' : 'Name, phone...' }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Entité' : 'Entity' }}
                </label>
                <select name="entite" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ $isFrench ? 'Toutes les entités' : 'All entities' }}</option>
                    <option value="centre_formation" {{ ($filters['entite'] ?? '') === 'centre_formation' ? 'selected' : '' }}>
                        {{ $isFrench ? 'Centre Formation' : 'Training Center' }}
                    </option>
                    <option value="auto_ecole" {{ ($filters['entite'] ?? '') === 'auto_ecole' ? 'selected' : '' }}>
                        {{ $isFrench ? 'Auto-école' : 'Driving School' }}
                    </option>
                    <option value="cooperative" {{ ($filters['entite'] ?? '') === 'cooperative' ? 'selected' : '' }}>
                        {{ $isFrench ? 'Coopérative' : 'Cooperative' }}
                    </option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Filière' : 'Field' }}
                </label>
                <select name="filiere" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ $isFrench ? 'Toutes les filières' : 'All fields' }}</option>
                    <option value="secretariat" {{ ($filters['filiere'] ?? '') === 'secretariat' ? 'selected' : '' }}>{{ $isFrench ? 'Secrétariat' : 'Secretariat' }}</option>
                    <option value="audiovisuel" {{ ($filters['filiere'] ?? '') === 'audiovisuel' ? 'selected' : '' }}>{{ $isFrench ? 'Audiovisuel' : 'Audiovisual' }}</option>
                    <option value="beaute" {{ ($filters['filiere'] ?? '') === 'beaute' ? 'selected' : '' }}>{{ $isFrench ? 'Beauté' : 'Beauty' }}</option>
                    <option value="digital" {{ ($filters['filiere'] ?? '') === 'digital' ? 'selected' : '' }}>Digital</option>
                    <option value="gestion" {{ ($filters['filiere'] ?? '') === 'gestion' ? 'selected' : '' }}>{{ $isFrench ? 'Gestion' : 'Management' }}</option>
                    <option value="comptabilite" {{ ($filters['filiere'] ?? '') === 'comptabilite' ? 'selected' : '' }}>{{ $isFrench ? 'Comptabilité' : 'Accounting' }}</option>
                    <option value="commerce" {{ ($filters['filiere'] ?? '') === 'commerce' ? 'selected' : '' }}>{{ $isFrench ? 'Commerce' : 'Commerce' }}</option>
                    <option value="informatique" {{ ($filters['filiere'] ?? '') === 'informatique' ? 'selected' : '' }}>{{ $isFrench ? 'Informatique' : 'IT' }}</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Statut' : 'Status' }}
                </label>
                <select name="statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ $isFrench ? 'Tous les statuts' : 'All statuses' }}</option>
                    <option value="en_attente" {{ ($filters['statut'] ?? '') === 'en_attente' ? 'selected' : '' }}>{{ $isFrench ? 'En attente' : 'Pending' }}</option>
                    <option value="valide" {{ ($filters['statut'] ?? '') === 'valide' ? 'selected' : '' }}>{{ $isFrench ? 'Validé' : 'Validated' }}</option>
                    <option value="en_cours" {{ ($filters['statut'] ?? '') === 'en_cours' ? 'selected' : '' }}>{{ $isFrench ? 'En cours' : 'In progress' }}</option>
                    <option value="termine" {{ ($filters['statut'] ?? '') === 'termine' ? 'selected' : '' }}>{{ $isFrench ? 'Terminé' : 'Completed' }}</option>
                    <option value="abandonne" {{ ($filters['statut'] ?? '') === 'abandonne' ? 'selected' : '' }}>{{ $isFrench ? 'Abandonné' : 'Dropped' }}</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">
                    <i class="fas fa-search mr-2"></i>
                    {{ $isFrench ? 'Filtrer' : 'Filter' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des étudiants -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">
                    {{ $etudiants->total() }} {{ $isFrench ? 'étudiants trouvés' : 'students found' }}
                </h3>
                <div class="text-sm text-gray-500">
                    {{ $isFrench ? 'Page' : 'Page' }} {{ $etudiants->currentPage() }} {{ $isFrench ? 'sur' : 'of' }} {{ $etudiants->lastPage() }}
                </div>
            </div>
        </div>

        @if($etudiants->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Étudiant' : 'Student' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Contact' : 'Contact' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Formation' : 'Training' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Statut' : 'Status' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Paiements' : 'Payments' }}
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Actions' : 'Actions' }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($etudiants as $etudiant)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($etudiant->photo_path)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($etudiant->photo_path) }}" alt="">
                                            @else
                                                <div class="h-10 w-10 rounded-full gradient-primary flex items-center justify-center text-white font-medium">
                                                    {{ substr($etudiant->nom, 0, 1) }}{{ substr($etudiant->prenoms, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $etudiant->nom }} {{ $etudiant->prenoms }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $etudiant->age }} {{ $isFrench ? 'ans' : 'years old' }} • {{ $etudiant->localisation }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $etudiant->numero_telephone }}</div>
                                    @if($etudiant->email)
                                        <div class="text-sm text-gray-500">{{ $etudiant->email }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        @switch($etudiant->entite)
                                            @case('centre_formation')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $isFrench ? 'Centre Formation' : 'Training Center' }}
                                                </span>
                                                @break
                                            @case('auto_ecole')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    {{ $isFrench ? 'Auto-école' : 'Driving School' }}
                                                </span>
                                                @break
                                            @default
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    {{ $isFrench ? 'Coopérative' : 'Cooperative' }}
                                                </span>
                                        @endswitch
                                    </div>
                                    @if($etudiant->filiere)
                                        <div class="text-sm text-gray-500 mt-1 capitalize">{{ str_replace('_', ' ', $etudiant->filiere) }}</div>
                                    @endif
                                    @if($etudiant->type_permis)
                                        <div class="text-sm text-gray-500 mt-1">{{ strtoupper($etudiant->type_permis) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($etudiant->statut)
                                        @case('en_attente')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                {{ $isFrench ? 'En attente' : 'Pending' }}
                                            </span>
                                            @break
                                        @case('valide')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ $isFrench ? 'Validé' : 'Validated' }}
                                            </span>
                                            @break
                                        @case('en_cours')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $isFrench ? 'En cours' : 'In progress' }}
                                            </span>
                                            @break
                                        @case('termine')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                {{ $isFrench ? 'Terminé' : 'Completed' }}
                                            </span>
                                            @break
                                        @default
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                {{ $isFrench ? 'Abandonné' : 'Dropped' }}
                                            </span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $totalPaye = $etudiant->paiements->sum('montant');
                                        $dernierPaiement = $etudiant->paiements->last();
                                        $montantRestant = $dernierPaiement ? $dernierPaiement->montant_restant : 0;
                                    @endphp
                                    <div class="text-sm text-gray-900 font-medium">{{ number_format($totalPaye) }} F</div>
                                    @if($montantRestant > 0)
                                        <div class="text-sm text-red-600">{{ $isFrench ? 'Reste' : 'Remaining' }}: {{ number_format($montantRestant) }} F</div>
                                    @else
                                        <div class="text-sm text-green-600">{{ $isFrench ? 'Soldé' : 'Paid' }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('admin.etudiants.show', $etudiant->id) }}" 
                                           class="text-blue-600 hover:text-blue-900" title="{{ $isFrench ? 'Voir' : 'View' }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.etudiants.edit', $etudiant->id) }}" 
                                           class="text-yellow-600 hover:text-yellow-900" title="{{ $isFrench ? 'Modifier' : 'Edit' }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($etudiant->statut === 'en_attente')
                                            <form method="POST" action="{{ route('admin.etudiants.valider', $etudiant->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-green-600 hover:text-green-900" 
                                                        title="{{ $isFrench ? 'Valider' : 'Validate' }}"
                                                        onclick="return confirm('{{ $isFrench ? 'Valider cette inscription ?' : 'Validate this registration?' }}')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.etudiants.toggle-actif', $etudiant->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="{{ $etudiant->actif ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900' }}" 
                                                    title="{{ $etudiant->actif ? ($isFrench ? 'Désactiver' : 'Deactivate') : ($isFrench ? 'Activer' : 'Activate') }}">
                                                <i class="fas fa-{{ $etudiant->actif ? 'ban' : 'check-circle' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $etudiants->appends($filters)->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">👥</div>
                <h3 class="text-xl font-medium text-gray-600 mb-2">
                    {{ $isFrench ? 'Aucun étudiant trouvé' : 'No students found' }}
                </h3>
                <p class="text-gray-500 mb-6">
                    {{ $isFrench ? 'Aucun étudiant ne correspond aux critères sélectionnés.' : 'No students match the selected criteria.' }}
                </p>
                <a href="{{ route('admin.etudiants.create') }}" class="btn-primary">
                    <i class="fas fa-plus mr-2"></i>
                    {{ $isFrench ? 'Ajouter un étudiant' : 'Add a student' }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
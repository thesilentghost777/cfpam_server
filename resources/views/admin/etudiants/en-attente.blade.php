@extends('layouts.admin')

@section('title', $isFrench ? 'Étudiants en Attente' : 'Pending Students')
@section('page-title', $isFrench ? 'Étudiants en Attente' : 'Pending Students')

@section('page-content')
<div class="space-y-6">
    <!-- Header avec statistiques -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $isFrench ? 'Validations en Attente' : 'Pending Validations' }}</h1>
                <p class="text-gray-600">{{ $isFrench ? 'Étudiants en attente de validation administrative' : 'Students awaiting administrative validation' }}</p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-lg p-4 text-white">
                    <div class="text-sm opacity-90">{{ $isFrench ? 'En attente' : 'Pending' }}</div>
                    <div class="text-2xl font-bold">{{ $etudiants->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    @if($etudiants->count() > 0)
        <!-- Actions groupées -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 md:mb-0">
                    {{ $isFrench ? 'Actions Groupées' : 'Bulk Actions' }}
                </h3>
                <div class="flex space-x-3">
                    <button onclick="validerTous()" class="btn-primary">
                        <i class="fas fa-check-double mr-2"></i>
                        {{ $isFrench ? 'Valider Tous' : 'Validate All' }}
                    </button>
                    <button onclick="exporterListe()" class="btn-outline">
                        <i class="fas fa-download mr-2"></i>
                        {{ $isFrench ? 'Exporter' : 'Export' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Liste des étudiants -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($etudiants as $etudiant)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                    <!-- Header de la carte -->
                    <div class="gradient-primary p-4 text-white">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                @if($etudiant->photo_path)
                                    <img class="h-12 w-12 rounded-full object-cover border-2 border-white" 
                                         src="{{ Storage::url($etudiant->photo_path) }}" alt="">
                                @else
                                    <div class="h-12 w-12 rounded-full bg-white bg-opacity-20 flex items-center justify-center text-white font-bold">
                                        {{ substr($etudiant->nom, 0, 1) }}{{ substr($etudiant->prenoms, 0, 1) }}
                                    </div>
                                @endif
                                <div class="ml-3">
                                    <h3 class="font-semibold">{{ $etudiant->nom }} {{ $etudiant->prenoms }}</h3>
                                    <p class="text-sm opacity-90">{{ $etudiant->age }} {{ $isFrench ? 'ans' : 'years old' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs opacity-75">{{ $isFrench ? 'Inscrit le' : 'Registered' }}</div>
                                <div class="text-sm font-medium">
                                    {{ $etudiant->date_inscription ? \Carbon\Carbon::parse($etudiant->date_inscription)->format('d/m/Y') : 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu de la carte -->
                    <div class="p-6">
                        <!-- Informations de contact -->
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-phone w-4 mr-3 text-blue-500"></i>
                                {{ $etudiant->numero_telephone }}
                            </div>
                            @if($etudiant->email)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-envelope w-4 mr-3 text-blue-500"></i>
                                    {{ $etudiant->email }}
                                </div>
                            @endif
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt w-4 mr-3 text-blue-500"></i>
                                {{ $etudiant->localisation }}
                            </div>
                        </div>

                        <!-- Formation -->
                        <div class="mb-4">
                            <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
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
                            </div>
                            
                            @if($etudiant->filiere)
                                <div class="mt-2 text-sm text-gray-600">
                                    <strong>{{ $isFrench ? 'Filière:' : 'Field:' }}</strong> 
                                    <span class="capitalize">{{ str_replace('_', ' ', $etudiant->filiere) }}</span>
                                </div>
                            @endif
                            
                            @if($etudiant->type_permis)
                                <div class="mt-2 text-sm text-gray-600">
                                    <strong>{{ $isFrench ? 'Permis:' : 'License:' }}</strong> 
                                    {{ strtoupper($etudiant->type_permis) }}
                                </div>
                            @endif
                        </div>

                        <!-- Parrainage -->
                        @if($etudiant->parrain)
                            <div class="mb-4 p-3 bg-purple-50 rounded-lg">
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-user-friends text-purple-600 mr-2"></i>
                                    <span class="text-purple-800">
                                        {{ $isFrench ? 'Parrainé par' : 'Sponsored by' }} 
                                        <strong>{{ $etudiant->parrain->nom }} {{ $etudiant->parrain->prenoms }}</strong>
                                    </span>
                                </div>
                            </div>
                        @endif


                        <!-- Actions -->
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.etudiants.show', $etudiant->id) }}" 
                               class="flex-1 btn-outline text-center text-sm py-2">
                                <i class="fas fa-eye mr-1"></i>
                                {{ $isFrench ? 'Voir' : 'View' }}
                            </a>
                            <form method="POST" action="{{ route('admin.etudiants.valider', $etudiant->id) }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full btn-primary text-sm py-2"
                                        onclick="return confirm('{{ $isFrench ? 'Valider cette inscription ?' : 'Validate this registration?' }}')">
                                    <i class="fas fa-check mr-1"></i>
                                    {{ $isFrench ? 'Valider' : 'Validate' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- État vide -->
        <div class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
            <div class="text-6xl mb-4">✅</div>
            <h3 class="text-xl font-medium text-gray-600 mb-2">
                {{ $isFrench ? 'Aucune validation en attente' : 'No pending validations' }}
            </h3>
            <p class="text-gray-500 mb-6">
                {{ $isFrench ? 'Toutes les inscriptions ont été traitées.' : 'All registrations have been processed.' }}
            </p>
            <a href="{{ route('admin.etudiants.create') }}" class="btn-primary">
                <i class="fas fa-plus mr-2"></i>
                {{ $isFrench ? 'Nouvel étudiant' : 'New student' }}
            </a>
        </div>
    @endif
</div>

@endsection
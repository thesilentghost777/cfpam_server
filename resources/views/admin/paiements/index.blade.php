@extends('layouts.admin')

@section('title', $isFrench ? 'Gestion des Paiements' : 'Payment Management')
@section('page-title', $isFrench ? 'Gestion des Paiements' : 'Payment Management')

@section('page-content')
<div class="space-y-6">
    <!-- Header avec actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $isFrench ? 'Liste des Paiements' : 'Payments List' }}</h1>
            <p class="text-gray-600">{{ $isFrench ? 'Gérez tous les paiements et encaissements' : 'Manage all payments and collections' }}</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('admin.paiements.create') }}" class="btn-primary">
                <i class="fas fa-plus mr-2"></i>
                {{ $isFrench ? 'Nouveau Paiement' : 'New Payment' }}
            </a>
            <button onclick="exporterPaiements()" class="btn-secondary">
                <i class="fas fa-download mr-2"></i>
                {{ $isFrench ? 'Exporter' : 'Export' }}
            </button>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="gradient-primary text-white p-3 rounded-lg">
                    <i class="fas fa-money-bill-wave text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Total Encaissé' : 'Total Collected' }}</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($paiements->sum('montant')) }} F</p>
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
                    <p class="text-3xl font-bold text-gray-900">{{ $paiements->total() }}</p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="bg-green-500 text-white p-3 rounded-lg">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Aujourd\'hui' : 'Today' }}</p>
                    <p class="text-3xl font-bold text-gray-900">
                        {{ number_format($paiements->where('date_paiement', today())->sum('montant')) }} F
                    </p>
                </div>
            </div>
        </div>

        <div class="card-hover bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="bg-purple-500 text-white p-3 rounded-lg">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $isFrench ? 'Moyenne' : 'Average' }}</p>
                    <p class="text-3xl font-bold text-gray-900">
                        {{ $paiements->count() > 0 ? number_format($paiements->sum('montant') / $paiements->count()) : 0 }} F
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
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
                    {{ $isFrench ? 'Mode de paiement' : 'Payment Method' }}
                </label>
                <select name="mode_paiement" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">{{ $isFrench ? 'Tous les modes' : 'All methods' }}</option>
                    <option value="especes" {{ ($filters['mode_paiement'] ?? '') === 'especes' ? 'selected' : '' }}>{{ $isFrench ? 'Espèces' : 'Cash' }}</option>
                    <option value="orange_money" {{ ($filters['mode_paiement'] ?? '') === 'orange_money' ? 'selected' : '' }}>Orange Money</option>
                    <option value="mtn_money" {{ ($filters['mode_paiement'] ?? '') === 'mtn_money' ? 'selected' : '' }}>MTN Money</option>
                    <option value="virement" {{ ($filters['mode_paiement'] ?? '') === 'virement' ? 'selected' : '' }}>{{ $isFrench ? 'Virement' : 'Transfer' }}</option>
                    <option value="cheque" {{ ($filters['mode_paiement'] ?? '') === 'cheque' ? 'selected' : '' }}>{{ $isFrench ? 'Chèque' : 'Check' }}</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ $isFrench ? 'Étudiant' : 'Student' }}
                </label>
                <input type="text" name="etudiant_search" value="{{ $filters['etudiant_search'] ?? '' }}" 
                       placeholder="{{ $isFrench ? 'Nom ou téléphone...' : 'Name or phone...' }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full">
                    <i class="fas fa-search mr-2"></i>
                    {{ $isFrench ? 'Filtrer' : 'Filter' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des paiements -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">
                    {{ $paiements->total() }} {{ $isFrench ? 'paiements trouvés' : 'payments found' }}
                </h3>
                <div class="text-sm text-gray-500">
                    {{ $isFrench ? 'Page' : 'Page' }} {{ $paiements->currentPage() }} {{ $isFrench ? 'sur' : 'of' }} {{ $paiements->lastPage() }}
                </div>
            </div>
        </div>

        @if($paiements->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Référence' : 'Reference' }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Étudiant' : 'Student' }}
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
                                {{ $isFrench ? 'Date' : 'Date' }}
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $isFrench ? 'Actions' : 'Actions' }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($paiements as $paiement)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $paiement->reference }}</div>
                                    <div class="text-sm text-gray-500">{{ $paiement->recu_numero }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($paiement->etudiant->photo_path)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($paiement->etudiant->photo_path) }}" alt="">
                                            @else
                                                <div class="h-10 w-10 rounded-full gradient-primary flex items-center justify-center text-white font-medium">
                                                    {{ substr($paiement->etudiant->nom, 0, 1) }}{{ substr($paiement->etudiant->prenoms, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $paiement->etudiant->nom }} {{ $paiement->etudiant->prenoms }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $paiement->etudiant->numero_telephone }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-lg font-bold text-green-600">{{ number_format($paiement->montant) }} F</div>
                                    @if($paiement->montant_restant > 0)
                                        <div class="text-sm text-red-600">{{ $isFrench ? 'Reste' : 'Remaining' }}: {{ number_format($paiement->montant_restant) }} F</div>
                                    @else
                                        <div class="text-sm text-green-600">{{ $isFrench ? 'Soldé' : 'Paid' }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @switch($paiement->mode_paiement)
                                            @case('especes') bg-green-100 text-green-800
                                            @case('orange_money') bg-orange-100 text-orange-800
                                            @case('mtn_money') bg-yellow-100 text-yellow-800
                                            @case('virement') bg-blue-100 text-blue-800
                                            @default bg-gray-100 text-gray-800
                                        @endswitch">
                                        @switch($paiement->mode_paiement)
                                            @case('especes')
                                                <i class="fas fa-money-bill mr-1"></i>
                                                {{ $isFrench ? 'Espèces' : 'Cash' }}
                                                @break
                                            @case('orange_money')
                                                <i class="fas fa-mobile-alt mr-1"></i>
                                                Orange Money
                                                @break
                                            @case('mtn_money')
                                                <i class="fas fa-mobile-alt mr-1"></i>
                                                MTN Money
                                                @break
                                            @case('virement')
                                                <i class="fas fa-university mr-1"></i>
                                                {{ $isFrench ? 'Virement' : 'Transfer' }}
                                                @break
                                            @default
                                                <i class="fas fa-credit-card mr-1"></i>
                                                {{ ucfirst($paiement->mode_paiement) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 capitalize">
                                        {{ str_replace('_', ' ', $paiement->type_frais) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}
                                    <div class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($paiement->created_at)->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('admin.paiements.show', $paiement->id) }}" 
                                           class="text-blue-600 hover:text-blue-900" title="{{ $isFrench ? 'Voir' : 'View' }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.paiements.edit', $paiement->id) }}" 
                                           class="text-yellow-600 hover:text-yellow-900" title="{{ $isFrench ? 'Modifier' : 'Edit' }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.paiements.recu', $paiement->id) }}" 
                                           class="text-green-600 hover:text-green-900" title="{{ $isFrench ? 'Télécharger reçu' : 'Download receipt' }}">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.paiements.destroy', $paiement->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" 
                                                    title="{{ $isFrench ? 'Supprimer' : 'Delete' }}"
                                                    onclick="return confirm('{{ $isFrench ? 'Supprimer ce paiement ?' : 'Delete this payment?' }}')">
                                                <i class="fas fa-trash"></i>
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
                {{ $paiements->appends($filters)->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">💳</div>
                <h3 class="text-xl font-medium text-gray-600 mb-2">
                    {{ $isFrench ? 'Aucun paiement trouvé' : 'No payments found' }}
                </h3>
                <p class="text-gray-500 mb-6">
                    {{ $isFrench ? 'Aucun paiement ne correspond aux critères sélectionnés.' : 'No payments match the selected criteria.' }}
                </p>
                <a href="{{ route('admin.paiements.create') }}" class="btn-primary">
                    <i class="fas fa-plus mr-2"></i>
                    {{ $isFrench ? 'Enregistrer un paiement' : 'Record a payment' }}
                </a>
            </div>
        @endif
    </div>
</div>


@endsection
@extends('layouts.admin')

@section('title', $isFrench ? 'Statistiques de Parrainage' : 'Referral Statistics')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-white to-pink-50">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-500 mb-2">
                        {{ $isFrench ? '🤝 Programme de Parrainage' : '🤝 Referral Program' }}
                    </h1>
                    <p class="text-gray-600">{{ $isFrench ? 'Analyse du système de fidélisation et parrainage' : 'Loyalty and referral system analysis' }}</p>
                </div>
                <a href="{{ route('admin.cfpam.dashboard') }}" class="bg-white hover:bg-gray-100 text-gray-800 px-6 py-3 rounded-lg shadow-md transition">
                    <i class="fas fa-arrow-left mr-2"></i>{{ $isFrench ? 'Retour' : 'Back' }}
                </a>
            </div>
        </div>

        <!-- Cartes Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-user-shield text-4xl opacity-80"></i>
                    <span class="text-xs bg-white/20 px-3 py-1 rounded-full">{{ $isFrench ? 'Total' : 'Total' }}</span>
                </div>
                <p class="text-4xl font-bold mb-1">{{ number_format($stats['total_parrains']) }}</p>
                <p class="text-purple-100 text-sm">{{ $isFrench ? 'Parrains Actifs' : 'Active Sponsors' }}</p>
            </div>

            <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-user-friends text-4xl opacity-80"></i>
                    <span class="text-xs bg-white/20 px-3 py-1 rounded-full">{{ $isFrench ? 'Total' : 'Total' }}</span>
                </div>
                <p class="text-4xl font-bold mb-1">{{ number_format($stats['total_filleuls']) }}</p>
                <p class="text-pink-100 text-sm">{{ $isFrench ? 'Filleuls Inscrits' : 'Referred Students' }}</p>
            </div>

            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-star text-4xl opacity-80"></i>
                    <span class="text-xs bg-white/20 px-3 py-1 rounded-full">{{ $isFrench ? 'Points' : 'Points' }}</span>
                </div>
                <p class="text-4xl font-bold mb-1">{{ number_format($stats['points_distribues']) }}</p>
                <p class="text-indigo-100 text-sm">{{ $isFrench ? 'Points Distribués' : 'Points Distributed' }}</p>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <i class="fas fa-gift text-4xl opacity-80"></i>
                    <span class="text-xs bg-white/20 px-3 py-1 rounded-full">FCFA</span>
                </div>
                <p class="text-4xl font-bold mb-1">{{ number_format($stats['reductions_accordees'], 0, ',', ' ') }}</p>
                <p class="text-green-100 text-sm">{{ $isFrench ? 'Réductions Accordées' : 'Discounts Granted' }}</p>
            </div>
        </div>

        <!-- KPI du Parrainage -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                <h4 class="text-lg font-semibold text-gray-800 mb-2">{{ $isFrench ? 'Moyenne Filleuls/Parrain' : 'Avg Referrals/Sponsor' }}</h4>
                <p class="text-3xl font-bold text-purple-600">{{ number_format($stats['moyenne_filleuls'], 2) }}</p>
                <p class="text-sm text-gray-600 mt-2">{{ $isFrench ? 'Performance moyenne du réseau' : 'Average network performance' }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-pink-500">
                <h4 class="text-lg font-semibold text-gray-800 mb-2">{{ $isFrench ? 'Taux de Parrainage' : 'Referral Rate' }}</h4>
                <p class="text-3xl font-bold text-pink-600">
                    {{ $stats['total_parrains'] > 0 ? number_format(($stats['total_filleuls'] / $stats['total_parrains']) * 100, 2) : 0 }}%
                </p>
                <p class="text-sm text-gray-600 mt-2">{{ $isFrench ? 'Efficacité du programme' : 'Program effectiveness' }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-indigo-500">
                <h4 class="text-lg font-semibold text-gray-800 mb-2">{{ $isFrench ? 'Valeur Moy. Réduction' : 'Avg Discount Value' }}</h4>
                <p class="text-3xl font-bold text-indigo-600">
                    {{ $stats['total_parrains'] > 0 ? number_format($stats['reductions_accordees'] / $stats['total_parrains'], 0, ',', ' ') : 0 }} FCFA
                </p>
                <p class="text-sm text-gray-600 mt-2">{{ $isFrench ? 'Par parrain actif' : 'Per active sponsor' }}</p>
            </div>
        </div>

        <!-- Top Parrains -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-trophy text-yellow-500 mr-3"></i>
                {{ $isFrench ? 'Top 10 Meilleurs Parrains' : 'Top 10 Best Sponsors' }}
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Rang' : 'Rank' }}</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Nom Complet' : 'Full Name' }}</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Contact' : 'Contact' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Filleuls' : 'Referrals' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Points' : 'Points' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Réduction' : 'Discount' }}</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">{{ $isFrench ? 'Entité' : 'Entity' }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($stats['top_parrains'] as $index => $parrain)
                        <tr class="hover:bg-gray-50 transition {{ $index < 3 ? 'bg-yellow-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($index === 0)
                                    <span class="text-2xl">🥇</span>
                                @elseif($index === 1)
                                    <span class="text-2xl">🥈</span>
                                @elseif($index === 2)
                                    <span class="text-2xl">🥉</span>
                                @else
                                    <span class="text-gray-600 font-semibold">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-800">{{ $parrain->nom_complet }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <i class="fas fa-phone text-green-600 mr-1"></i>{{ $parrain->numero_telephone }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-4 py-2 bg-purple-100 text-purple-800 rounded-full font-bold">
                                    {{ $parrain->filleuls_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full font-semibold text-sm">
                                    {{ number_format($parrain->points_fidelite) }} pts
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center font-bold text-green-600">
                                {{ number_format($parrain->reduction_parrainage, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $parrain->entite === 'centre_formation' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $parrain->entite === 'auto_ecole' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $parrain->entite === 'cooperative' ? 'bg-green-100 text-green-800' : '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $parrain->entite)) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach

                        @if($stats['top_parrains']->isEmpty())
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>{{ $isFrench ? 'Aucun parrain actif pour le moment' : 'No active sponsors yet' }}</p>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

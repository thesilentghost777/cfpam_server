@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="{{ $isFrench ? 'fr' : 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $isFrench ? 'Administration' : 'Administration')</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Figtree', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .gradient-primary {
            background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
        }
        
        .gradient-secondary {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        }
        
        .gradient-accent {
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #374151;
            border-radius: 0.5rem;
            transition: all 0.2s;
            text-decoration: none;
            margin-bottom: 0.25rem;
        }
        
        .sidebar-link:hover {
            background-color: #EFF6FF;
            color: #2563EB;
        }
        
        .sidebar-link.active {
            background-color: #DBEAFE;
            color: #1E40AF;
            font-weight: 500;
        }
        
        .sidebar-link i {
            width: 1.25rem;
            margin-right: 0.75rem;
        }
        
        .btn-primary {
            background-color: #2563EB;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background-color 0.2s;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            background-color: #1D4ED8;
        }
        
        .btn-secondary {
            background-color: #EAB308;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background-color 0.2s;
            border: none;
            cursor: pointer;
        }
        
        .btn-secondary:hover {
            background-color: #CA8A04;
        }
        
        .btn-outline {
            border: 2px solid #2563EB;
            color: #2563EB;
            background-color: transparent;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .btn-outline:hover {
            background-color: #2563EB;
            color: white;
        }
        
        /* Scrollbar styling */
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #F3F4F6;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #D1D5DB;
            border-radius: 3px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #9CA3AF;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Desktop -->
        <aside class="hidden md:flex md:flex-shrink-0 md:w-64 bg-white border-r border-gray-200">
            <div class="flex flex-col w-full">
                <!-- Logo -->
                <div class="flex items-center flex-shrink-0 px-4 py-5 border-b border-gray-200">
                    <div class="gradient-primary text-white p-3 rounded-xl shadow-lg">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <h1 class="text-xl font-bold text-gray-900">CFPAM</h1>
                        <p class="text-sm text-gray-500">{{ $isFrench ? 'Administration' : 'Administration' }}</p>
                    </div>
                </div>
                
                <!-- Navigation -->
                <nav class="flex-1 px-3 py-4 overflow-y-auto sidebar-scroll">
                    <a href="{{ route('admin.cfpam.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.cfpam.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>{{ $isFrench ? 'Tableau de bord' : 'Dashboard' }}</span>
                    </a>
                    
                    <a href="{{ route('admin.etudiants.index') }}" class="sidebar-link {{ request()->routeIs('admin.etudiants.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>{{ $isFrench ? 'Étudiants' : 'Students' }}</span>
                    </a>
                    
                    <a href="{{ route('admin.etudiants.en-attente') }}" class="sidebar-link {{ request()->routeIs('admin.etudiants.en-attente') ? 'active' : '' }}">
                        <i class="fas fa-clock"></i>
                        <span>{{ $isFrench ? 'En attente' : 'Pending' }}</span>
                        @php
                            $enAttente = \App\Models\Etudiant::where('statut', 'en_attente')->count();
                        @endphp
                        @if($enAttente > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full font-medium">{{ $enAttente }}</span>
                        @endif
                    </a>
                    
                    <a href="{{ route('admin.paiements.index') }}" class="sidebar-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
                        <i class="fas fa-credit-card"></i>
                        <span>{{ $isFrench ? 'Paiements' : 'Payments' }}</span>
                    </a>
                    
                    <!-- Reports Section -->
                    <div class="pt-6 mt-4 border-t border-gray-200">
                        <p class="px-3 mb-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            {{ $isFrench ? 'Statistiques supplementaires' : 'Additional Statistics' }}
                        </p>
                        <a href="{{ route('admin.cfpam.stats.entite', 'centre_formation') }}" class="sidebar-link">
                            <i class="fas fa-school"></i>
                            <span>{{ $isFrench ? 'Centre Formation' : 'Training Center' }}</span>
                        </a>
                        <a href="{{ route('admin.cfpam.stats.entite', 'auto_ecole') }}" class="sidebar-link">
                            <i class="fas fa-car"></i>
                            <span>{{ $isFrench ? 'Auto-école' : 'Driving School' }}</span>
                        </a>
                      
                    </div>

                     <!-- Reports Section -->
                  <div class="pt-6 mt-4 border-t border-gray-200">
    <p class="px-3 mb-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
        {{ $isFrench ? 'Rapport' : 'Report' }}
    </p>
    <a href="{{ route('rapports.index') }}" class="sidebar-link">
        <i class="fas fa-file-alt"></i>
        <span>{{ $isFrench ? 'Rapports' : 'Reports' }}</span>
    </a>
</div>

                </nav>
            </div>
        </aside>

        <!-- Main content wrapper -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top bar -->
            <header class="bg-white shadow-sm border-b border-gray-200 flex-shrink-0">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button class="md:hidden text-gray-500 hover:text-gray-700 mr-4" onclick="toggleSidebar()">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h2 class="text-2xl font-bold text-gray-900">@yield('page-title')</h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="hidden sm:block text-sm text-gray-600">
                            {{ $isFrench ? 'Connecté en tant que' : 'Logged in as' }} 
                            <strong class="text-gray-900">{{ auth()->user()->name }}</strong>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 transition-colors p-2" title="{{ $isFrench ? 'Déconnexion' : 'Logout' }}">
                                <i class="fas fa-sign-out-alt text-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto bg-gray-50">
                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r shadow-sm" role="alert">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-3 text-lg"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r shadow-sm" role="alert">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    @yield('page-content')
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile sidebar overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 hidden md:hidden transition-opacity" onclick="toggleSidebar()"></div>
    
    <!-- Mobile sidebar -->
    <div id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden">
        <div class="flex flex-col h-full">
            <!-- Mobile header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-white">
                <div class="flex items-center">
                    <div class="gradient-primary text-white p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <span class="ml-2 text-lg font-bold text-gray-900">EduManager</span>
                </div>
                <button onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-700 p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile navigation -->
            <nav class="flex-1 px-3 py-4 overflow-y-auto">
                <a href="{{ route('admin.cfpam.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.cfpam.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>{{ $isFrench ? 'Tableau de bord' : 'Dashboard' }}</span>
                </a>
                
                <a href="{{ route('admin.etudiants.index') }}" class="sidebar-link {{ request()->routeIs('admin.etudiants.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>{{ $isFrench ? 'Étudiants' : 'Students' }}</span>
                </a>
                
                <a href="{{ route('admin.etudiants.en-attente') }}" class="sidebar-link {{ request()->routeIs('admin.etudiants.en-attente') ? 'active' : '' }}">
                    <i class="fas fa-clock"></i>
                    <span>{{ $isFrench ? 'En attente' : 'Pending' }}</span>
                    @php
                        $enAttente = \App\Models\Etudiant::where('statut', 'en_attente')->count();
                    @endphp
                    @if($enAttente > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full font-medium">{{ $enAttente }}</span>
                    @endif
                </a>
                
                <a href="{{ route('admin.paiements.index') }}" class="sidebar-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
                    <i class="fas fa-credit-card"></i>
                    <span>{{ $isFrench ? 'Paiements' : 'Payments' }}</span>
                </a>
                
                <div class="pt-6 mt-4 border-t border-gray-200">
                    <p class="px-3 mb-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        {{ $isFrench ? 'Rapports' : 'Reports' }}
                    </p>
                    <a href="{{ route('admin.cfpam.stats.entite', 'centre_formation') }}" class="sidebar-link">
                        <i class="fas fa-school"></i>
                        <span>{{ $isFrench ? 'Centre Formation' : 'Training Center' }}</span>
                    </a>
                    <a href="{{ route('admin.cfpam.stats.entite', 'auto_ecole') }}" class="sidebar-link">
                        <i class="fas fa-car"></i>
                        <span>{{ $isFrench ? 'Auto-école' : 'Driving School' }}</span>
                    </a>
                    <a href="{{ route('admin.cfpam.stats.paiements') }}" class="sidebar-link">
                        <i class="fas fa-chart-bar"></i>
                        <span>{{ $isFrench ? 'Rapport Paiements' : 'Payment Report' }}</span>
                    </a>
                </div>
            </nav>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('mobile-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        
        // Close sidebar when clicking a link on mobile
        document.querySelectorAll('#mobile-sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    toggleSidebar();
                }
            });
        });
    </script>
</body>
</html>
@endsection
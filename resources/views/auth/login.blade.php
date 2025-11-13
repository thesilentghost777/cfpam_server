<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gradient-to-br from-blue-50 via-white to-yellow-50 font-['Figtree']">
    
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-md space-y-8">
            
            <!-- Logo et titre -->
            <div class="text-center" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                <div x-show="show" 
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 -translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl shadow-xl mb-6 transform hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-lock text-white text-3xl"></i>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-2" x-show="show"
                    x-transition:enter="transition ease-out duration-500 delay-100"
                    x-transition:enter-start="opacity-0 translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0">
                    Bon retour !
                </h2>
                
                <p class="text-gray-600 text-lg" x-show="show"
                   x-transition:enter="transition ease-out duration-500 delay-200"
                   x-transition:enter-start="opacity-0"
                   x-transition:enter-end="opacity-100">
                    Connectez-vous à votre compte
                </p>
            </div>

            <!-- Carte de connexion -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 sm:p-10 space-y-6 border border-gray-100"
                 x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 300)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <!-- Messages d'erreur -->
                @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg" role="alert">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                        <div class="flex-1">
                            <p class="font-semibold text-red-800 mb-1">Erreur de connexion</p>
                            <ul class="text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Formulaire -->
                <form method="POST" action="{{ route('login') }}" 
      class="space-y-5" 
      x-data="{ loading: false }"
      @submit="loading = true">
    @csrf

    <!-- Email -->
    <div class="space-y-2">
        <label for="email" class="block text-sm font-semibold text-gray-700 flex items-center">
            <i class="fas fa-envelope text-blue-600 mr-2"></i>
            Adresse e-mail
        </label>
        <input 
            id="email" 
            name="email" 
            type="email" 
            required 
            autocomplete="email" 
            value="{{ old('email') }}"
            class="w-full px-4 py-3.5 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:bg-white transition-all duration-300 outline-none text-gray-900 placeholder-gray-400"
            placeholder="votreemail@exemple.com">
    </div>

    <!-- Mot de passe -->
    <div class="space-y-2" x-data="{ showPassword: false }">
        <label for="password" class="block text-sm font-semibold text-gray-700 flex items-center">
            <i class="fas fa-key text-blue-600 mr-2"></i>
            Mot de passe
        </label>
        <div class="relative">
            <input 
                :type="showPassword ? 'text' : 'password'" 
                id="password" 
                name="password" 
                required 
                autocomplete="current-password"
                class="w-full px-4 py-3.5 pr-12 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:bg-white transition-all duration-300 outline-none text-gray-900 placeholder-gray-400"
                placeholder="••••••••">
            <button 
                type="button" 
                @click="showPassword = !showPassword"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-2">
                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
            </button>
        </div>
    </div>

    <!-- Options -->
    <div class="flex items-center justify-between flex-wrap gap-3">
        <label class="flex items-center cursor-pointer group">
            <input 
                type="checkbox" 
                name="remember" 
                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 cursor-pointer">
            <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-900 transition-colors">
                Se souvenir de moi
            </span>
        </label>

        @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" 
           class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition-colors hover:underline">
            Mot de passe oublié ?
        </a>
        @endif
    </div>

    <!-- Bouton -->
    <button 
        type="submit"
        :disabled="loading"
        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
        <span x-show="!loading">Se connecter</span>
        <span x-show="loading" class="flex items-center gap-2">
            <i class="fas fa-spinner fa-spin"></i>
            Connexion...
        </span>
        <i x-show="!loading" class="fas fa-arrow-right"></i>
    </button>
</form>


                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500 font-medium">OU</span>
                    </div>
                </div>

                <!-- Lien vers l'inscription -->
                <div class="text-center">
                    <p class="text-gray-600">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}" 
                           class="font-bold text-yellow-600 hover:text-yellow-700 transition-colors hover:underline ml-1">
                            Créer un compte
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-sm text-gray-500 space-y-2"
                 x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 600)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100">
                <p>© {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
                <div class="flex justify-center gap-4">
                    <a href="#" class="hover:text-blue-600 transition-colors">Conditions</a>
                    <span>•</span>
                    <a href="#" class="hover:text-blue-600 transition-colors">Confidentialité</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
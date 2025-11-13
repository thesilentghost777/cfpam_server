<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gradient-to-br from-yellow-50 via-white to-blue-50 font-['Figtree']">
    
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-md space-y-8">
            
            <!-- Logo et titre -->
            <div class="text-center" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                <div x-show="show" 
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 -translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl shadow-xl mb-6 transform hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-user-plus text-white text-3xl"></i>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-2" x-show="show"
                    x-transition:enter="transition ease-out duration-500 delay-100"
                    x-transition:enter-start="opacity-0 translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0">
                    Créer un compte
                </h2>
                
                <p class="text-gray-600 text-lg" x-show="show"
                   x-transition:enter="transition ease-out duration-500 delay-200"
                   x-transition:enter-start="opacity-0"
                   x-transition:enter-end="opacity-100">
                    Rejoignez-nous en quelques clics
                </p>
            </div>

            <!-- Carte d'inscription -->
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
                            <p class="font-semibold text-red-800 mb-1">Erreurs de validation</p>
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
                <form method="POST" action="{{ route('register') }}" class="space-y-5" 
                      x-data="{ 
                          loading: false, 
                          password: '', 
                          passwordConfirm: '',
                          passwordStrength: 0,
                          getStrength() {
                              let strength = 0;
                              if (this.password.length >= 8) strength++;
                              if (/[a-z]/.test(this.password)) strength++;
                              if (/[A-Z]/.test(this.password)) strength++;
                              if (/[0-9]/.test(this.password)) strength++;
                              if (/[^a-zA-Z0-9]/.test(this.password)) strength++;
                              this.passwordStrength = strength;
                          }
                      }">
                    @csrf

                    <!-- Nom complet -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 flex items-center">
                            <i class="fas fa-user text-yellow-600 mr-2"></i>
                            Nom complet
                        </label>
                        <div class="relative">
                            <input 
                                id="name" 
                                name="name" 
                                type="text" 
                                autocomplete="name" 
                                required 
                                value="{{ old('name') }}"
                                class="w-full px-4 py-3.5 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-100 focus:bg-white transition-all duration-300 outline-none text-gray-900 placeholder-gray-400"
                                placeholder="Mr Tatkeu Job">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-gray-700 flex items-center">
                            <i class="fas fa-envelope text-yellow-600 mr-2"></i>
                            Adresse e-mail
                        </label>
                        <div class="relative">
                            <input 
                                id="email" 
                                name="email" 
                                type="email" 
                                autocomplete="email" 
                                required 
                                value="{{ old('email') }}"
                                class="w-full px-4 py-3.5 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-100 focus:bg-white transition-all duration-300 outline-none text-gray-900 placeholder-gray-400"
                                placeholder="tatkeujob@gmail.com">
                        </div>
                    </div>

                   <!-- Mot de passe (SANS x-data séparé) -->
    <div class="space-y-2">
        <label for="password" class="block text-sm font-semibold text-gray-700 flex items-center">
            <i class="fas fa-key text-yellow-600 mr-2"></i>
            Mot de passe
        </label>
        <div class="relative">
            <input 
                :type="showPassword ? 'text' : 'password'" 
                id="password" 
                name="password" 
                required 
                autocomplete="new-password"
                x-model="password"
                @input="getStrength()"
                class="w-full px-4 py-3.5 pr-12 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-100 focus:bg-white transition-all duration-300 outline-none text-gray-900 placeholder-gray-400"
                placeholder="••••••••">
            <button 
                type="button" 
                @click="showPassword = !showPassword"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-2">
                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
            </button>
        </div>
        
        <!-- Indicateur de force (reste identique) -->
    </div>

    <!-- Confirmation du mot de passe (SANS x-data séparé) -->
    <div class="space-y-2">
        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 flex items-center">
            <i class="fas fa-check-circle text-yellow-600 mr-2"></i>
            Confirmer le mot de passe
        </label>
        <div class="relative">
            <input 
                :type="showPasswordConfirm ? 'text' : 'password'" 
                id="password_confirmation" 
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                x-model="passwordConfirm"
                class="w-full px-4 py-3.5 pr-12 bg-gray-50 border-2 border-gray-200 rounded-xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-100 focus:bg-white transition-all duration-300 outline-none text-gray-900 placeholder-gray-400"
                placeholder="••••••••">
            <button 
                type="button" 
                @click="showPasswordConfirm = !showPasswordConfirm"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-2">
                <i :class="showPasswordConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
            </button>
        </div>
        
        <!-- Messages de vérification (restent identiques) -->
    </div>

    <!-- Bouton d'inscription (MODIFIÉ) -->
    <button 
        type="submit"
        :disabled="loading"
        class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-yellow-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
        <span x-show="!loading">Créer mon compte</span>
        <span x-show="loading" class="flex items-center gap-2">
            <i class="fas fa-spinner fa-spin"></i>
            Création en cours...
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

                <!-- Lien vers la connexion -->
                <div class="text-center">
                    <p class="text-gray-600">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}" 
                           class="font-bold text-blue-600 hover:text-blue-800 transition-colors hover:underline ml-1">
                            Se connecter
                        </a>
                    </p>
                </div>
            </div>

            <!-- Avantages -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4"
                 x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 600)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0">
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-2">
                        <i class="fas fa-bolt text-blue-600 text-xl"></i>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">Rapide</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-yellow-100 rounded-full mb-2">
                        <i class="fas fa-shield-alt text-yellow-600 text-xl"></i>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">Sécurisé</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-2">
                        <i class="fas fa-heart text-blue-600 text-xl"></i>
                    </div>
                    <p class="text-xs font-semibold text-gray-700">Gratuit</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-sm text-gray-500 space-y-2"
                 x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 800)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100">
                <p>© {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
                <div class="flex justify-center gap-4">
                    <a href="#" class="hover:text-yellow-600 transition-colors">Aide</a>
                    <span>•</span>
                    <a href="#" class="hover:text-yellow-600 transition-colors">Support</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
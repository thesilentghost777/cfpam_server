#!/bin/bash

echo "🚀 Initialisation du système CFPAM GROUP"
echo "========================================"

# Migrations
echo "📋 Création des migrations..."
php artisan make:migration create_cfpam_tables

# Models
echo "📦 Création des modèles..."
php artisan make:model Etudiant
php artisan make:model Paiement

# Services
echo "⚙️ Création des services..."
mkdir -p app/Services
touch app/Services/EtudiantService.php
touch app/Services/PaiementService.php
touch app/Services/StatistiqueService.php

# Controllers Admin
echo "🎛️ Création des contrôleurs Admin..."
php artisan make:controller Admin/EtudiantController
php artisan make:controller Admin/PaiementController
php artisan make:controller Admin/StatistiqueController

# Controllers API
echo "🌐 Création des contrôleurs API..."
php artisan make:controller Api/InscriptionController
php artisan make:controller Api/ListingController

# Requests
echo "✅ Création des requests de validation..."
php artisan make:request PreInscriptionRequest
php artisan make:request EnregistrerPaiementRequest

# Routes
echo "🛣️ Création du fichier de routes..."
touch routes/cfpam_routes.php

# Vues
echo "🎨 Création des répertoires de vues..."
mkdir -p resources/views/admin/etudiants
mkdir -p resources/views/admin/paiements
mkdir -p resources/views/admin/statistiques
mkdir -p resources/views/pdf

# PDF Template
echo "📄 Création du template PDF..."
touch resources/views/pdf/recu-paiement.blade.php

# Installation de dompdf si pas installé
echo "📦 Installation de dompdf..."
composer require barryvdh/laravel-dompdf

echo ""
echo "✅ Initialisation terminée!"
echo ""
echo "📝 Prochaines étapes:"
echo "1. Exécuter les migrations: php artisan migrate"
echo "2. Ajouter require __DIR__.'/cfpam_routes.php'; dans routes/web.php"
echo "3. Créer les vues Blade dans resources/views/admin/"
echo "4. Configurer les permissions d'accès si nécessaire"
echo ""
echo "🎉 Bonne configuration!"

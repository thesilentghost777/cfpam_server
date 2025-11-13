<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - CFPAM GROUP Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: #f8f9fc;
            min-height: 100vh;
            color: #1a1a2e;
        }

        .header-banner {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 2rem 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .nav-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 0;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-logo-icon {
            background: #ffd700;
            width: 48px;
            height: 48px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #1e3c72;
            font-size: 18px;
            letter-spacing: -0.5px;
        }

        .nav-logo-text {
            color: white;
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn-nav {
            padding: 0.75rem 1.75rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .btn-login {
            color: white;
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .btn-register {
            background: #ffd700;
            color: #1e3c72;
            font-weight: 700;
        }

        .btn-register:hover {
            background: #ffed4e;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
        }

        .hero-section {
            text-align: center;
            padding: 3rem 0 2rem;
        }

        .hero-section h1 {
            color: white;
            font-size: 2.75rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            letter-spacing: -0.5px;
        }

        .hero-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.25rem;
            font-weight: 400;
        }

        .main-content {
            padding: 3rem 0;
        }

        .section-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1e3c72;
            margin-bottom: 2.5rem;
            text-align: center;
            letter-spacing: -0.5px;
        }

        .entities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .entity-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid var(--accent-color);
        }

        .entity-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .entity-card.formation {
            --accent-color: #1e3c72;
        }

        .entity-card.autoecole {
            --accent-color: #ffd700;
        }

        .entity-card.cooperative {
            --accent-color: #4a90e2;
        }

        .entity-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .entity-icon {
            width: 56px;
            height: 56px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            background: var(--accent-color);
            color: white;
        }

        .entity-card.autoecole .entity-icon {
            background: #ffd700;
            color: #1e3c72;
        }

        .entity-card h2 {
            color: #1a1a2e;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .entity-card p {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .features-list {
            list-style: none;
        }

        .features-list li {
            padding: 0.75rem 0;
            color: #475569;
            display: flex;
            align-items: flex-start;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .features-list li:last-child {
            border-bottom: none;
        }

        .features-list li::before {
            content: '✓';
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            background: var(--accent-color);
            color: white;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            margin-right: 0.75rem;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .entity-card.autoecole .features-list li::before {
            background: #ffd700;
            color: #1e3c72;
        }

        .capabilities-section {
            background: white;
            border-radius: 12px;
            padding: 3rem 2.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 3rem;
        }

        .capabilities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .capability-item {
            padding: 1.5rem;
            border-radius: 8px;
            background: #f8f9fc;
            transition: all 0.2s ease;
            border: 1px solid #e2e8f0;
        }

        .capability-item:hover {
            border-color: #1e3c72;
            box-shadow: 0 4px 12px rgba(30, 60, 114, 0.1);
            transform: translateY(-2px);
        }

        .capability-icon {
            font-size: 36px;
            margin-bottom: 1rem;
            display: block;
        }

        .capability-item h3 {
            color: #1e3c72;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .capability-item p {
            color: #64748b;
            font-size: 0.9rem;
            line-height: 1.6;
            margin: 0;
        }

        .cta-section {
            text-align: center;
            padding: 2rem 0 4rem;
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 1rem 3rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(30, 60, 114, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(30, 60, 114, 0.4);
        }

        .info-banner {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 3rem 0;
            text-align: center;
        }

        .info-banner h3 {
            color: #1e3c72;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .info-banner p {
            color: #1e3c72;
            font-size: 0.95rem;
            opacity: 0.9;
            margin: 0;
        }

        @media (max-width: 768px) {
            .nav-bar {
                flex-direction: column;
                gap: 1.5rem;
            }

            .nav-buttons {
                width: 100%;
            }

            .btn-nav {
                flex: 1;
                text-align: center;
            }

            .hero-section h1 {
                font-size: 2rem;
            }

            .entities-grid {
                grid-template-columns: 1fr;
            }

            .capabilities-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header-banner">
        <div class="container">
            <nav class="nav-bar">
                <div class="nav-logo">
                    <div class="nav-logo-icon">CF</div>
                    <span class="nav-logo-text">CFPAM GROUP</span>
                </div>
                <div class="nav-buttons">
                    <a href="{{ route('login') }}" class="btn-nav btn-login">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-nav btn-register">Inscription</a>
                </div>
            </nav>

            <div class="hero-section">
                <h1>Système de Gestion CFPAM GROUP</h1>
                <p>Plateforme Administrative Centralisée</p>
            </div>
        </div>
    </div>

    <div class="container main-content">
        <h2 class="section-title">Nos Trois Entités</h2>
        
        <div class="entities-grid">
            <div class="entity-card formation">
                <div class="entity-header">
                    <div class="entity-icon">🎓</div>
                    <h2>Centre de Formation</h2>
                </div>
                <p>CFPAM - Centre de Formation Professionnelle des Arts et Métiers. Agrément N° 071/MINEFOPVSG/DFOP/SDGSF/SACD</p>
                <ul class="features-list">
                    <li>Gestion des diplômes AQP, CQP, DQP et BTS</li>
                    <li>Suivi personnalisé des étudiants par filière</li>
                    <li>Gestion des paiements et tranches échelonnées</li>
                    <li>8 filières professionnelles disponibles</li>
                    <li>Système de subvention pour les 15-35 ans</li>
                </ul>
            </div>

            <div class="entity-card autoecole">
                <div class="entity-header">
                    <div class="entity-icon">🚗</div>
                    <h2>Auto-École Ange Raphaël</h2>
                </div>
                <p>Formation professionnelle au permis de conduire avec instructeurs certifiés et méthodes pédagogiques éprouvées</p>
                <ul class="features-list">
                    <li>Formation complète Permis A (motocyclettes)</li>
                    <li>Formation complète Permis B (véhicules légers)</li>
                    <li>Cours théoriques et pratiques personnalisés</li>
                    <li>Suivi individuel de la progression</li>
                    <li>Programme de parrainage avec réductions</li>
                </ul>
            </div>

            <div class="entity-card cooperative">
                <div class="entity-header">
                    <div class="entity-icon">🤝</div>
                    <h2>Coopérative CFPAM</h2>
                </div>
                <p>Services coopératifs et accompagnement des membres du groupe CFPAM dans leurs projets professionnels</p>
                <ul class="features-list">
                    <li>Gestion centralisée des membres</li>
                    <li>Suivi des activités coopératives</li>
                    <li>Système de cotisations et paiements</li>
                    <li>Rapports et analyses détaillés</li>
                    <li>Support administratif complet</li>
                </ul>
            </div>
        </div>

        <div class="info-banner">
            <h3>Agrément Officiel</h3>
            <p>Centre agréé par le Ministère de l'Emploi et de la Formation Professionnelle - Agrément N° 071/MINEFOPVSG/DFOP/SDGSF/SACD</p>
        </div>

        <div class="capabilities-section">
            <h2 class="section-title">Capacités de la Plateforme Administrative</h2>
            <div class="capabilities-grid">
                <div class="capability-item">
                    <span class="capability-icon">📊</span>
                    <h3>Analyses et Statistiques</h3>
                    <p>Tableaux de bord détaillés avec analyses par groupe, filière et période d'activité</p>
                </div>

                <div class="capability-item">
                    <span class="capability-icon">💰</span>
                    <h3>Gestion Financière</h3>
                    <p>Suivi en temps réel des paiements, tranches et soldes pour chaque étudiant</p>
                </div>

                <div class="capability-item">
                    <span class="capability-icon">🧾</span>
                    <h3>Édition de Reçus</h3>
                    <p>Génération et impression automatique de reçus officiels personnalisés</p>
                </div>

                <div class="capability-item">
                    <span class="capability-icon">👥</span>
                    <h3>Base de Données Étudiants</h3>
                    <p>Gestion complète des inscriptions avec validation et suivi personnalisé</p>
                </div>

                <div class="capability-item">
                    <span class="capability-icon">📈</span>
                    <h3>Rapports d'Activité</h3>
                    <p>Vue d'ensemble consolidée des activités de toutes les entités du groupe</p>
                </div>

                <div class="capability-item">
                    <span class="capability-icon">🎁</span>
                    <h3>Programme de Fidélité</h3>
                    <p>Système de parrainage avec attribution automatique de points et réductions</p>
                </div>

                <div class="capability-item">
                    <span class="capability-icon">📋</span>
                    <h3>Pré-inscriptions</h3>
                    <p>Traitement et validation des demandes d'inscription en ligne</p>
                </div>

                <div class="capability-item">
                    <span class="capability-icon">🔍</span>
                    <h3>Recherche Avancée</h3>
                    <p>Outils de filtrage et recherche multicritères pour accès rapide aux données</p>
                </div>
            </div>
        </div>

        <div class="cta-section">
            <a href="{{ route('login') }}" class="btn-primary">Accéder au Tableau de Bord Administratif</a>
        </div>
    </div>
</body>
</html>
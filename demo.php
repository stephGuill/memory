<?php
// Ouverture de balise PHP pour exécuter du code PHP
session_start(); // Fonction PHP - Démarre une nouvelle session ou reprend une session existante

// Ajouter quelques données de démonstration si la session est vide
// Condition pour vérifier si le tableau des scores n'existe pas ou est vide
if (empty($_SESSION['scores'])) {
    // Fonction empty() : vérifie si une variable est vide, null ou n'existe pas
    // Variable superglobale $_SESSION : tableau associatif contenant les données de session
    
    $_SESSION['scores'] = [
        // Assignation d'un tableau multidimensionnel à la session
        // Chaque élément est un tableau associatif représentant une partie
        [
            // Premier tableau associatif représentant une partie d'Alice
            'player' => 'Alice', // Clé 'player' avec valeur string
            'score' => 8500, // Clé 'score' avec valeur entière
            'moves' => 8, // Nombre de mouvements (entier)
            'time' => 45, // Temps en secondes (entier)
            'difficulty' => 6, // Niveau de difficulté (entier)
            'date' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            // Fonction date() : formate une date selon un format donné
            // Fonction strtotime() : convertit une description textuelle en timestamp
            // '-2 hours' : chaîne relative pour calculer il y a 2 heures
        ],
        [
            // Deuxième tableau associatif pour Bob
            'player' => 'Bob', // Nom du joueur
            'score' => 7200, // Score obtenu
            'moves' => 12, // Nombre de mouvements
            'time' => 65, // Temps de jeu
            'difficulty' => 6, // Difficulté du niveau
            'date' => date('Y-m-d H:i:s', strtotime('-1 hour'))
            // Date calculée : il y a 1 heure
        ],
        [
            // Troisième tableau pour Charlie
            'player' => 'Charlie',
            'score' => 9100,
            'moves' => 6,
            'time' => 38,
            'difficulty' => 6,
            'date' => date('Y-m-d H:i:s', strtotime('-30 minutes'))
            // Date calculée : il y a 30 minutes
        ],
        [
            // Quatrième tableau pour une autre partie d'Alice
            'player' => 'Alice', // Même joueur, partie différente
            'score' => 7800,
            'moves' => 10,
            'time' => 52,
            'difficulty' => 8, // Difficulté plus élevée
            'date' => date('Y-m-d H:i:s', strtotime('-15 minutes'))
            // Date calculée : il y a 15 minutes
        ]
    ];
    
    $_SESSION['players'] = [
        // Tableau associatif des statistiques des joueurs
        // Clé = nom du joueur, Valeur = tableau de ses statistiques
        'Alice' => [
            // Statistiques pour le joueur Alice
            'name' => 'Alice', // Nom du joueur (string)
            'totalGames' => 2, // Nombre total de parties jouées (entier)
            'bestScore' => 8500, // Meilleur score obtenu (entier)
            'totalScore' => 16300, // Somme de tous les scores (entier)
            'bestTime' => 45, // Meilleur temps en secondes (entier)
            'totalMoves' => 18 // Total des mouvements sur toutes les parties (entier)
        ],
        'Bob' => [
            // Statistiques pour le joueur Bob
            'name' => 'Bob',
            'totalGames' => 1, // Une seule partie jouée
            'bestScore' => 7200,
            'totalScore' => 7200, // Total = meilleur car une seule partie
            'bestTime' => 65,
            'totalMoves' => 12
        ],
        'Charlie' => [
            // Statistiques pour le joueur Charlie
            'name' => 'Charlie',
            'totalGames' => 1,
            'bestScore' => 9100, // Meilleur score de tous les joueurs
            'totalScore' => 9100,
            'bestTime' => 38, // Temps le plus rapide
            'totalMoves' => 6 // Moins de mouvements (plus efficace)
        ]
    ];
}
// Fin de la condition if (empty($_SESSION['scores']))

// Nettoyer les données de démonstration
// Condition composée pour vérifier une action de nettoyage via GET
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    // Fonction isset() : vérifie si la variable existe et n'est pas null
    // Variable superglobale $_GET : contient les paramètres de l'URL
    // Opérateur logique && : ET - les deux conditions doivent être vraies
    // Opérateur de comparaison === : égalité stricte (type et valeur)
    
    unset($_SESSION['scores']); // Fonction unset() : supprime la variable scores de la session
    unset($_SESSION['players']); // Supprime les statistiques des joueurs de la session
    unset($_SESSION['current_game']); // Supprime la partie en cours de la session
    header('Location: demo.php'); // Fonction header() : redirection HTTP vers la même page
    exit; // Fonction exit : arrête l'exécution du script après la redirection
}
?>
<!-- Fermeture de balise PHP et début du HTML -->
<!DOCTYPE html>
<!-- Déclaration du type de document HTML5 -->
<html lang="fr">
<!-- Balise HTML racine avec attribut de langue français -->
<head>
    <!-- Section head contenant les métadonnées -->
    <meta charset="UTF-8">
    <!-- Métadonnée définissant l'encodage des caractères UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Métadonnée pour le responsive design (adaptation mobile) -->
    <title>Démonstration - Memory Game PHP</title>
    <!-- Titre de la page affiché dans l'onglet du navigateur -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Lien vers la feuille de style CSS externe -->
</head>
<body>
    <!-- Corps de la page HTML -->
    <div class="container">
        <!-- Conteneur principal avec classe CSS "container" -->
        <header>
            <!-- En-tête de la page -->
            <h1>🎮 Démonstration Memory Game PHP</h1>
            <!-- Titre principal de niveau 1 avec emoji manette -->
            <nav>
                <!-- Section de navigation -->
                <a href="index.php" class="nav-link">Jouer</a>
                <!-- Lien vers la page d'accueil/jeu -->
                <a href="leaderboard.php" class="nav-link">Classement</a>
                <!-- Lien vers la page de classement -->
                <a href="profile.php" class="nav-link">Profil</a>
                <!-- Lien vers la page de profil -->
                <a href="demo.php" class="nav-link active">Démo</a>
                <!-- Lien vers la page actuelle avec classe "active" -->
            </nav>
        </header>

        <main>
            <!-- Section principale du contenu -->
            <div style="max-width: 800px; margin: 0 auto;">
                <!-- Conteneur avec style CSS inline pour limiter la largeur et centrer -->
                <div class="welcome-section">
                    <!-- Section d'accueil avec classe CSS -->
                    <h2>🚀 Démonstration des Fonctionnalités</h2>
                    <!-- Titre de niveau 2 avec emoji fusée -->
                    <p>Cette page présente toutes les fonctionnalités du Memory Game PHP avec des données de test.</p>
                    <!-- Paragraphe descriptif de la page -->
                </div>

                <div class="info-section">
                    <!-- Section d'informations avec classe CSS -->
                    <div class="info-card">
                        <!-- Première carte d'information -->
                        <h3>🎯 Tester le Jeu</h3>
                        <!-- Titre de niveau 3 avec emoji cible -->
                        <p>Commencez une nouvelle partie pour tester la logique de jeu complète.</p>
                        <!-- Description de la fonctionnalité -->
                        <p><a href="index.php" class="btn btn-primary">Nouvelle Partie</a></p>
                        <!-- Paragraphe contenant un lien avec classes CSS de bouton principal -->
                    </div>

                    <div class="info-card">
                        <!-- Deuxième carte d'information -->
                        <h3>🏆 Voir les Classements</h3>
                        <!-- Titre avec emoji trophée -->
                        <p>Consultez les classements avec des données de démonstration pré-remplies.</p>
                        <!-- Description de la fonctionnalité classement -->
                        <p><a href="leaderboard.php" class="btn btn-primary">Classements</a></p>
                        <!-- Lien vers la page de classement -->
                    </div>

                    <div class="info-card">
                        <!-- Troisième carte d'information -->
                        <h3>👤 Consulter les Profils</h3>
                        <!-- Titre avec emoji personne -->
                        <p>Explorez les profils des joueurs de démonstration avec leurs statistiques.</p>
                        <!-- Description de la fonctionnalité profils -->
                        <p><a href="profile.php" class="btn btn-primary">Profils</a></p>
                        <!-- Lien vers la page de profil -->
                    </div>

                    <div class="info-card">
                        <!-- Quatrième carte d'information -->
                        <h3>🧪 Tests d'Installation</h3>
                        <!-- Titre avec emoji tube à essai -->
                        <p>Vérifiez que tout fonctionne correctement avec notre script de test.</p>
                        <!-- Description de la fonctionnalité de test -->
                        <p><a href="test_installation.php" class="btn btn-primary">Tests</a></p>
                        <!-- Lien vers le script de test d'installation -->
                    </div>
                </div>

                <div style="background: #f7fafc; padding: 25px; border-radius: 15px; margin: 30px 0;">
                    <!-- Conteneur avec style CSS inline pour une section avec fond coloré -->
                    <h3>📊 État Actuel des Données</h3>
                    <!-- Titre de niveau 3 avec emoji graphique -->
                    <div class="stats-grid">
                        <!-- Grille de statistiques avec classe CSS -->
                        <div class="stat-card">
                            <!-- Première carte de statistique -->
                            <h4>Parties jouées</h4>
                            <!-- Titre de niveau 4 -->
                            <span class="stat-value"><?php echo count($_SESSION['scores'] ?? []); ?></span>
                            <!-- Élément span avec valeur PHP dynamique -->
                            <!-- Fonction count() : compte les éléments d'un tableau -->
                            <!-- Opérateur null coalescing ?? : retourne [] si $_SESSION['scores'] est null -->
                            <!-- Fonction echo : affiche la valeur -->
                        </div>
                        <div class="stat-card">
                            <!-- Deuxième carte de statistique -->
                            <h4>Joueurs enregistrés</h4>
                            <!-- Titre pour les joueurs -->
                            <span class="stat-value"><?php echo count($_SESSION['players'] ?? []); ?></span>
                            <!-- Compte le nombre de joueurs avec même logique de sécurité -->
                        </div>
                        <div class="stat-card">
                            <!-- Troisième carte de statistique -->
                            <h4>Partie en cours</h4>
                            <!-- Titre pour l'état de la partie -->
                            <span class="stat-value"><?php echo isset($_SESSION['current_game']) ? 'Oui' : 'Non'; ?></span>
                            <!-- Opérateur ternaire ? : pour afficher Oui/Non selon l'existence de current_game -->
                            <!-- Fonction isset() : vérifie si la variable existe -->
                        </div>
                        <div class="stat-card">
                            <!-- Quatrième carte de statistique -->
                            <h4>Session active</h4>
                            <!-- Titre pour l'état de la session -->
                            <span class="stat-value"><?php echo session_status() === PHP_SESSION_ACTIVE ? 'Oui' : 'Non'; ?></span>
                            <!-- Fonction session_status() : retourne l'état de la session -->
                            <!-- Constante PHP_SESSION_ACTIVE : constante prédéfinie pour session active -->
                            <!-- Opérateur === : comparaison stricte -->
                        </div>
                    </div>
                </div>

                <div style="background: linear-gradient(45deg, #667eea, #764ba2); color: white; padding: 25px; border-radius: 15px; margin: 30px 0;">
                    <h3>✨ Fonctionnalités Démontrées</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                        <div>
                            <strong>🎮 Jeu Complet</strong><br>
                            Logique de retournement, appariement, scoring
                        </div>
                        <div>
                            <strong>💾 Stockage Session</strong><br>
                            Sauvegarde automatique en session PHP
                        </div>
                        <div>
                            <strong>🏆 Classements</strong><br>
                            Top 10 scores et joueurs avec tri
                        </div>
                        <div>
                            <strong>👤 Profils</strong><br>
                            Statistiques et historique des joueurs
                        </div>
                        <div>
                            <strong>📱 Responsive</strong><br>
                            Interface adaptée à tous les écrans
                        </div>
                        <div>
                            <strong>🧪 Tests</strong><br>
                            Vérification automatique de l'installation
                        </div>
                    </div>
                </div>

                <div style="background: #fff3cd; color: #856404; padding: 20px; border-radius: 10px; margin: 30px 0; border-left: 4px solid #ffc107;">
                    <h4>ℹ️ Note sur les Données</h4>
                    <p>Les données de démonstration sont stockées dans la session PHP et seront perdues à la fermeture du navigateur. Pour une utilisation en production, vous pourriez :</p>
                    <ul>
                        <li>Sauvegarder en fichiers JSON</li>
                        <li>Utiliser une base de données</li>
                        <li>Implémenter des cookies persistants</li>
                    </ul>
                </div>

                <div style="text-align: center; margin-top: 40px;">
                    <!-- Conteneur centré avec style CSS inline -->
                    <h3>🎯 Actions de Démonstration</h3>
                    <!-- Titre de niveau 3 avec emoji cible -->
                    <p>
                        <!-- Paragraphe contenant les liens d'action -->
                        <a href="profile.php?player=Alice" class="btn btn-primary">Voir Profil Alice</a>
                        <!-- Lien vers le profil d'Alice avec paramètre GET player=Alice -->
                        <a href="profile.php?player=Charlie" class="btn btn-primary">Voir Profil Charlie</a>
                        <!-- Lien vers le profil de Charlie avec paramètre GET -->
                        <a href="demo.php?action=clear" class="btn btn-secondary" 
                           onclick="return confirm('Supprimer toutes les données de démonstration ?')">
                           <!-- Lien de réinitialisation avec :
                                - Paramètre GET action=clear
                                - Classe CSS btn-secondary pour style différent
                                - Attribut onclick avec fonction JavaScript confirm()
                                - La fonction confirm() affiche une boîte de dialogue de confirmation
                                - return : retourne le résultat (true/false) pour continuer ou annuler -->
                           Réinitialiser Données
                        </a>
                    </p>
                </div>

                <div style="background: #d1ecf1; color: #0c5460; padding: 20px; border-radius: 10px; margin: 30px 0; border-left: 4px solid #bee5eb;">
                    <h4>🚀 Commencer à Jouer</h4>
                    <p>Prêt à tester ? Commencez une nouvelle partie et voyez toutes les fonctionnalités en action !</p>
                    <p style="text-align: center; margin-top: 15px;">
                        <a href="index.php" class="btn" style="background: #0c5460; color: white;">🎮 Commencer une Partie</a>
                    </p>
                </div>
            </div>
        </main>
        <!-- Fin de la section principale -->

        <footer>
            <!-- Pied de page -->
            <p>&copy; 2025 Memory Game PHP - Démonstration Complète</p>
            <!-- Paragraphe avec symbole copyright et informations -->
        </footer>
    </div>
    <!-- Fin du conteneur principal -->
</body>
<!-- Fin du corps de la page -->
</html>
<!-- Fin du document HTML -->
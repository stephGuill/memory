<?php
// Ouverture de balise PHP pour exécuter du code PHP
session_start(); // Fonction PHP - Démarre une nouvelle session ou reprend une session existante
require_once 'classes/ScoreManager.php'; // Directive require_once : inclut le fichier de classe ScoreManager une seule fois

$scoreManager = new ScoreManager(); // Instanciation d'un objet de la classe ScoreManager avec constructeur
$topScores = $scoreManager->getTopScores(); // Appel de méthode pour récupérer les meilleurs scores sous forme de tableau
$topPlayers = $scoreManager->getTopPlayers(); // Appel de méthode pour récupérer les statistiques des meilleurs joueurs
?>
<!-- Fermeture de balise PHP et début du HTML -->
<!DOCTYPE html>
<!-- Déclaration du type de document HTML5 -->
<html lang="fr">
<!-- Balise HTML racine avec attribut de langue français -->
<head>
    <!-- Section head contenant les métadonnées de la page -->
    <meta charset="UTF-8">
    <!-- Métadonnée définissant l'encodage des caractères UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Métadonnée pour le responsive design (adaptation mobile) -->
    <title>Memory Game - Classement</title>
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
            <h1>🧠 Memory Game PHP</h1>
            <!-- Titre principal de niveau 1 avec emoji cerveau -->
            <nav>
                <!-- Section de navigation -->
                <a href="index.php" class="nav-link">Jouer</a>
                <!-- Lien vers la page d'accueil/jeu -->
                <a href="leaderboard.php" class="nav-link active">Classement</a>
                <!-- Lien vers la page actuelle avec classe "active" -->
                <a href="profile.php" class="nav-link">Profil</a>
                <!-- Lien vers la page de profil -->
            </nav>
        </header>

        <main>
            <!-- Section principale du contenu -->
            <div class="leaderboard-container">
                <!-- Conteneur spécifique au classement avec classe CSS -->
                <?php echo $scoreManager->getLeaderboardHTML(); ?>
                <!-- Appel de méthode getLeaderboardHTML() sur l'objet $scoreManager -->
                <!-- Cette méthode génère le HTML du classement des scores -->
                <!-- echo : affiche directement le HTML retourné -->

                <?php if (!empty($topPlayers)): ?>
                    <!-- Condition PHP pour afficher le tableau des joueurs s'il y en a -->
                    <!-- Fonction empty() avec négation ! : vérifie que le tableau n'est pas vide -->
                    <!-- Syntaxe alternative PHP avec : au lieu d'accolades -->
                    <div class="leaderboard">
                        <!-- Conteneur du classement avec classe CSS -->
                        <h2>👑 Top 10 des Meilleurs Joueurs</h2>
                        <!-- Titre de niveau 2 avec emoji couronne -->
                        <div class="table-responsive stacked-table">
                        <table class="leaderboard-table players-table" aria-label="Classement des meilleurs joueurs">
                            <!-- Tableau HTML avec classe CSS pour le style -->
                            <thead>
                                <!-- En-tête du tableau -->
                                <tr>
                                    <!-- Ligne d'en-tête -->
                                    <th>Rang</th>
                                    <!-- Cellule d'en-tête pour le rang -->
                                    <th>Joueur</th>
                                    <!-- Cellule d'en-tête pour le nom du joueur -->
                                    <th>Meilleur Score</th>
                                    <!-- Cellule d'en-tête pour le score maximum -->
                                    <th>Parties Jouées</th>
                                    <!-- Cellule d'en-tête pour le nombre de parties -->
                                    <th>Score Moyen</th>
                                    <!-- Cellule d'en-tête pour la moyenne -->
                                    <th>Meilleur Temps</th>
                                    <!-- Cellule d'en-tête pour le temps record -->
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Corps du tableau -->
                                <?php $rank = 1; // Initialise le compteur de rang ?>
                                <?php foreach ($topPlayers as $playerName => $player): ?>
                                    <!-- Boucle foreach pour itérer sur le tableau $topPlayers -->
                                    <!-- $playerName : clé associative (nom du joueur) -->
                                    <!-- $player : valeur (tableau associatif des données du joueur) -->
                                    <?php 
                                    // Bloc PHP pour calculer les données d'affichage
                                    $medal = $rank <= 3 ? ['🥇', '🥈', '🥉'][$rank - 1] : $rank;
                                    // Conversion explicite en entier avec (int) pour éviter les erreurs de type
                                    // Opérateur ternaire ? : pour afficher médaille ou numéro
                                    // Tableau littéral ['🥇', '🥈', '🥉'] avec accès par index
                                    // Condition $rank <= 3 : les 3 premiers ont une médaille
                                    // Opérateur ternaire ? : pour afficher médaille ou numéro
                                    // Tableau littéral ['🥇', '🥈', '🥉'] avec accès par index
                                    // Condition $rank <= 3 : les 3 premiers ont une médaille
                                    
                                    $bestTime = $player['bestTime'] !== PHP_INT_MAX ? ScoreManager::formatTime($player['bestTime']) : '--:--';
                                    // Opérateur ternaire pour formater le temps
                                    // PHP_INT_MAX : constante pour la valeur entière maximale
                                    // Opérateur !== : différent strict (type et valeur)
                                    // ScoreManager::formatTime() : appel de méthode statique pour formater le temps
                                    
                                    $averageScore = $player['totalGames'] > 0 ? round((int)$player['totalScore'] / (int)$player['totalGames']) : 0;
                                    // Calcul du score moyen avec protection contre division par zéro
                                    // Conversion explicite en entier avec (int) pour éviter les erreurs de type
                                    // Fonction round() : arrondit un nombre décimal
                                    // Opérateur / : division arithmétique
                                    ?>
                                    <tr>
                                        <!-- Ligne du tableau pour un joueur -->
                                        <td class="rank" data-label="Rang"><?php echo $medal; ?></td>
                                        <!-- Cellule du rang avec classe CSS -->
                                        <!-- echo : affiche la médaille ou le numéro calculé -->
                                        <td class="player" data-label="Joueur">
                                            <!-- Cellule du joueur avec classe CSS -->
                                            <a href="profile.php?player=<?php echo urlencode($player['name']); ?>">
                                                <!-- Lien vers le profil du joueur -->
                                                <!-- Paramètre GET player= avec nom encodé -->
                                                <!-- Fonction urlencode() : encode le nom pour URL -->
                                                <!-- Accès à la clé 'name' du tableau $player -->
                                                <?php echo htmlspecialchars($player['name']); ?>
                                                <!-- Fonction htmlspecialchars() : sécurise l'affichage contre XSS -->
                                                <!-- echo : affiche le nom du joueur -->
                                            </a>
                                        </td>
                                        <td class="score" data-label="Meilleur score"><?php echo $player['bestScore']; ?></td>
                                        <!-- Cellule du meilleur score -->
                                        <!-- Accès direct à la clé 'bestScore' du tableau associatif -->
                                        <td class="games" data-label="Parties jouées"><?php echo $player['totalGames']; ?></td>
                                        <!-- Cellule du nombre de parties jouées -->
                                        <td class="average" data-label="Score moyen"><?php echo $averageScore; ?></td>
                                        <!-- Cellule du score moyen calculé précédemment -->
                                        <td class="time" data-label="Meilleur temps"><?php echo $bestTime; ?></td>
                                        <!-- Cellule du meilleur temps formaté -->
                                    </tr>
                                    <?php $rank++; // Incrémente le rang pour le joueur suivant ?>
                                <?php endforeach; ?>
                                <!-- Fin de la boucle foreach -->
                            </tbody>
                        </table>
                        </div>
                    </div>
                <?php endif; ?>
                <!-- Fin de la condition d'affichage du tableau -->

                <div class="stats-summary" style="background: #f7fafc; padding: 25px; border-radius: 15px; margin-top: 30px; text-align: center;">
                    <!-- Conteneur des statistiques générales avec style CSS inline -->
                    <h3>📊 Statistiques Générales</h3>
                    <!-- Titre de niveau 3 avec emoji graphique -->
                    <div class="stats-grid">
                        <!-- Grille des statistiques avec classe CSS -->
                        <div class="stat-card">
                            <!-- Première carte de statistique -->
                            <h4>Total des parties</h4>
                            <!-- Titre de niveau 4 -->
                            <span class="stat-value"><?php echo count($scoreManager->getScores()); ?></span>
                            <!-- Élément span avec valeur dynamique -->
                            <!-- Fonction count() : compte les éléments d'un tableau -->
                            <!-- Appel de méthode getScores() sur l'objet $scoreManager -->
                            <!-- echo : affiche le nombre total de parties -->
                        </div>
                        <div class="stat-card">
                            <!-- Deuxième carte de statistique -->
                            <h4>Joueurs actifs</h4>
                            <!-- Titre pour les joueurs -->
                            <span class="stat-value"><?php echo count($scoreManager->getPlayers()); ?></span>
                            <!-- Même logique pour compter les joueurs -->
                            <!-- Appel de méthode getPlayers() sur l'objet -->
                        </div>
                        <?php if (!empty($topScores)): ?>
                            <!-- Condition pour afficher les stats du meilleur si des scores existent -->
                            <!-- Vérification que le tableau $topScores n'est pas vide -->
                        <div class="stat-card">
                            <!-- Troisième carte conditionnelle -->
                            <h4>Meilleur score</h4>
                            <!-- Titre pour le score record -->
                            <span class="stat-value"><?php echo $topScores[0]['score']; ?></span>
                            <!-- Accès au premier élément [0] du tableau $topScores -->
                            <!-- Accès à la clé 'score' du tableau associatif -->
                            <!-- Le tableau est déjà trié, donc [0] = meilleur score -->
                        </div>
                        <div class="stat-card">
                            <!-- Quatrième carte conditionnelle -->
                            <h4>Meilleur joueur</h4>
                            <!-- Titre pour le meilleur joueur -->
                            <span class="stat-value" style="font-size: 1rem;">
                                <!-- Span avec style CSS inline pour ajuster la taille -->
                                <a href="profile.php?player=<?php echo urlencode($topScores[0]['player']); ?>" style="color: #667eea; text-decoration: none;">
                                    <!-- Lien vers le profil du meilleur joueur -->
                                    <!-- Style inline pour couleur et suppression soulignement -->
                                    <!-- Paramètre GET avec nom du joueur encodé -->
                                    <!-- Accès à la clé 'player' du premier score -->
                                    <?php echo htmlspecialchars($topScores[0]['player']); ?>
                                    <!-- Affichage sécurisé du nom du joueur -->
                                </a>
                            </span>
                        </div>
                        <?php endif; ?>
                        <!-- Fin de la condition pour les stats du meilleur -->
                    </div>
                </div>

                <div style="text-align: center; margin-top: 30px;">
                    <!-- Conteneur centré avec style CSS inline -->
                    <a href="index.php" class="btn btn-primary">Jouer une partie</a>
                    <!-- Lien vers la page d'accueil avec style de bouton principal -->
                    <a href="profile.php" class="btn btn-secondary">Rechercher un profil</a>
                    <!-- Lien vers la page de profil avec style de bouton secondaire -->
                </div>
            </div>
            <!-- Fin du conteneur de classement -->
        </main>
        <!-- Fin de la section principale -->

        <footer>
            <!-- Pied de page -->
            <p>&copy; 2025 Memory Game PHP</p>
            <!-- Paragraphe avec symbole copyright et informations -->
        </footer>
    </div>
    <!-- Fin du conteneur principal -->
</body>
<!-- Fin du corps de la page -->
</html>
<!-- Fin du document HTML -->
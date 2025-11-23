<?php
// Ouverture de balise PHP pour exécuter du code PHP
session_start(); // Fonction PHP - Démarre une nouvelle session ou reprend une session existante
require_once 'classes/ScoreManager.php'; // Directive require_once : inclut le fichier de classe ScoreManager une seule fois

$scoreManager = new ScoreManager(); // Instanciation d'un objet de la classe ScoreManager avec constructeur
$playerName = $_GET['player'] ?? $_POST['player'] ?? '';
// Variable avec opérateurs null coalescing chaînés (??)
// Première priorité : paramètre GET 'player' de l'URL
// Deuxième priorité : paramètre POST 'player' du formulaire
// Valeur par défaut : chaîne vide '' si aucun des deux n'existe
// Variable superglobale $_GET : contient les paramètres de l'URL
// Variable superglobale $_POST : contient les données du formulaire POST

$error = ''; // Initialisation d'une variable string vide pour les messages d'erreur
$playerStats = null; // Initialisation d'une variable à null pour stocker les statistiques du joueur

// Condition pour traiter le nom du joueur s'il est fourni
if (!empty($playerName)) {
    // Fonction empty() avec négation ! : vérifie que la variable n'est pas vide
    $playerStats = $scoreManager->getPlayerStats($playerName); // Appel de méthode pour récupérer les statistiques du joueur
    // Condition pour vérifier si le joueur existe
    if (!$playerStats) {
        // Si getPlayerStats() retourne false, null ou une valeur falsy
        $error = "Joueur '$playerName' non trouvé."; // Message d'erreur avec interpolation de variable
    }
}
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
    <title>Memory Game - Profil Joueur</title>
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
                <a href="leaderboard.php" class="nav-link">Classement</a>
                <!-- Lien vers la page de classement -->
                <a href="profile.php" class="nav-link active">Profil</a>
                <!-- Lien vers la page actuelle avec classe "active" -->
            </nav>
        </header>

        <main>
            <!-- Section principale du contenu -->
            <div class="profile-container">
                <!-- Conteneur spécifique aux profils avec classe CSS -->
                <?php if (empty($playerName)): ?>
                    <!-- Condition PHP pour afficher la recherche si aucun nom n'est fourni -->
                    <!-- Fonction empty() : vérifie si la variable est vide -->
                    <!-- Syntaxe alternative PHP avec : au lieu d'accolades -->
                    <div class="profile-search">
                        <!-- Conteneur de recherche avec classe CSS -->
                        <h2>👤 Rechercher un Profil</h2>
                        <!-- Titre de niveau 2 avec emoji personne -->
                        <form method="POST" class="search-form">
                            <!-- Formulaire HTML avec méthode POST et classe CSS -->
                            <!-- method="POST" : les données seront envoyées via POST (plus sécurisé que GET) -->
                            <div class="form-group">
                                <!-- Groupe de champs de formulaire -->
                                <label for="player">Nom du joueur :</label>
                                <!-- Étiquette associée au champ par l'attribut "for" -->
                                <input type="text" id="player" name="player" required 
                                       placeholder="Entrez le nom du joueur" maxlength="20">
                                <!-- Champ de saisie de texte avec attributs :
                                     - type="text" : type de champ texte
                                     - id : identifiant unique pour l'association label
                                     - name : nom pour récupération en PHP via $_POST
                                     - required : champ obligatoire (validation HTML5)
                                     - placeholder : texte d'aide affiché dans le champ vide
                                     - maxlength : nombre maximum de caractères autorisés -->
                            </div>
                            <button type="submit" class="btn btn-primary">Rechercher</button>
                            <!-- Bouton de soumission du formulaire avec classes CSS -->
                        </form>

                        <?php if (count($scoreManager->getPlayers()) > 0): ?>
                            <!-- Condition PHP pour afficher la liste des joueurs s'il y en a -->
                            <!-- Fonction count() : compte les éléments d'un tableau -->
                            <!-- Appel de méthode getPlayers() sur l'objet $scoreManager -->
                            <!-- Opérateur > : comparaison supérieur à 0 -->
                            <div class="players-list">
                                <!-- Conteneur de la liste des joueurs -->
                                <h3>Joueurs existants :</h3>
                                <!-- Titre de niveau 3 -->
                                <div class="players-grid">
                                    <!-- Grille des joueurs avec classe CSS -->
                                    <?php foreach ($scoreManager->getPlayers() as $player): ?>
                                        <!-- Boucle foreach pour itérer sur tous les joueurs -->
                                        <!-- $player : variable contenant les données de chaque joueur -->
                                        <a href="profile.php?player=<?php echo urlencode($player['name']); ?>" 
                                           class="player-card">
                                            <!-- Lien vers le profil du joueur -->
                                            <!-- Paramètre GET player= avec nom encodé pour l'URL -->
                                            <!-- Fonction urlencode() : encode les caractères spéciaux pour URL -->
                                            <!-- Accès à la clé 'name' du tableau associatif $player -->
                                            <!-- Classe CSS "player-card" pour le style de carte -->
                                            <span class="player-name"><?php echo htmlspecialchars($player['name']); ?></span>
                                            <!-- Élément span pour le nom du joueur -->
                                            <!-- Fonction htmlspecialchars() : sécurise contre les attaques XSS -->
                                            <span class="player-stats">
                                                <!-- Élément span pour les statistiques du joueur -->
                                                <?php echo $player['totalGames']; ?> parties - 
                                                <!-- Affichage du nombre total de parties -->
                                                <!-- Accès à la clé 'totalGames' du tableau -->
                                                Score max: <?php echo $player['bestScore']; ?>
                                                <!-- Affichage du meilleur score -->
                                                <!-- Accès à la clé 'bestScore' du tableau -->
                                            </span>
                                        </a>
                                    <?php endforeach; ?>
                                    <!-- Fin de la boucle foreach -->
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Bloc else : exécuté s'il n'y a aucun joueur enregistré -->
                            <div class="no-data">
                                <!-- Conteneur pour l'affichage "aucune donnée" -->
                                <p>Aucun joueur enregistré pour le moment.</p>
                                <!-- Paragraphe informatif -->
                                <p><a href="index.php" class="btn">Commencer à jouer</a></p>
                                <!-- Lien vers le jeu avec style de bouton -->
                            </div>
                        <?php endif; ?>
                        <!-- Fin de la condition count($scoreManager->getPlayers()) > 0 -->
                    </div>

                <?php elseif (!empty($error)): ?>
                    <!-- Condition elseif pour afficher une erreur si elle existe -->
                    <!-- Fonction empty() avec négation ! : vérifie que $error n'est pas vide -->
                    <div class="message error">
                        <!-- Conteneur de message avec classes CSS pour style d'erreur -->
                        <h2>❌ Joueur non trouvé</h2>
                        <!-- Titre de niveau 2 avec emoji croix -->
                        <p><?php echo htmlspecialchars($error); ?></p>
                        <!-- Affichage sécurisé du message d'erreur -->
                        <!-- Fonction htmlspecialchars() : protection contre XSS -->
                        <p><a href="profile.php" class="btn btn-secondary">Retour à la recherche</a></p>
                        <!-- Lien de retour avec style de bouton secondaire -->
                    </div>

                <?php else: ?>
                    <!-- Bloc else : exécuté quand un joueur valide est trouvé -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
                        <!-- Conteneur avec style CSS inline utilisant Flexbox -->
                        <!-- display: flex : disposition flexible -->
                        <!-- justify-content: space-between : espacement maximal entre éléments -->
                        <!-- align-items: center : centrage vertical -->
                        <!-- flex-wrap: wrap : retour à la ligne si nécessaire (responsive) -->
                        <!-- gap: 15px : espacement entre éléments flexibles -->
                        <h2>👤 Profil de <?php echo htmlspecialchars($playerName); ?></h2>
                        <!-- Titre avec nom du joueur sécurisé -->
                        <!-- Interpolation de la variable $playerName dans le titre -->
                        <a href="profile.php" class="btn btn-secondary">Rechercher un autre joueur</a>
                        <!-- Lien pour nouvelle recherche -->
                    </div>

                    <?php echo $scoreManager->getPlayerProfileHTML($playerName); ?>
                    <!-- Appel de méthode getPlayerProfileHTML() sur l'objet $scoreManager -->
                    <!-- Cette méthode génère le HTML complet du profil du joueur -->
                    <!-- echo : affiche directement le HTML retourné -->

                    <div style="text-align: center; margin-top: 30px;">
                        <!-- Conteneur centré avec style CSS inline -->
                        <a href="index.php" class="btn btn-primary">Jouer une nouvelle partie</a>
                        <!-- Lien vers nouvelle partie avec style de bouton principal -->
                        <a href="leaderboard.php" class="btn btn-secondary">Voir le classement</a>
                        <!-- Lien vers classement avec style de bouton secondaire -->
                    </div>
                <?php endif; ?>
                <!-- Fin de la condition principale if/elseif/else -->
            </div>
            <!-- Fin du conteneur de profil -->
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
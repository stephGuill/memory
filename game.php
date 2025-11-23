<?php
// Ouverture de balise PHP pour exécuter du code PHP
session_start(); // Fonction PHP - Démarre une nouvelle session ou reprend une session existante
require_once 'classes/Game.php'; // Directive require_once : inclut le fichier de classe Game une seule fois

$message = ''; // Initialisation d'une variable string vide pour les messages à afficher
$messageType = ''; // Initialisation d'une variable string vide pour le type de message (success, error, info)

// Créer une nouvelle partie
// Condition composée pour vérifier si les paramètres de nouvelle partie sont présents
if (isset($_GET['new']) && isset($_GET['player']) && isset($_GET['difficulty'])) {
    // Fonction isset() : vérifie si les variables existent dans $_GET
    // Variable superglobale $_GET : contient les paramètres de l'URL
    // Opérateur logique && : ET - toutes les conditions doivent être vraies
    
    $playerName = trim($_GET['player']); // Fonction trim() : supprime les espaces en début/fin de chaîne
    $difficulty = intval($_GET['difficulty']); // Fonction intval() : convertit une valeur en entier
    
    // Condition pour valider les données reçues
    if (!empty($playerName) && $difficulty >= 3 && $difficulty <= 12) {
        // Fonction empty() : vérifie si une variable est vide
        // Opérateur ! : négation logique (NOT)
        // Opérateurs de comparaison >= et <= : supérieur/inférieur ou égal
        
        $game = new Game($playerName, $difficulty); // Instanciation d'un objet de classe Game avec constructeur
        $_SESSION['current_game'] = serialize($game); // Fonction serialize() : convertit l'objet en chaîne pour stockage en session
        $message = "Nouvelle partie commencée ! Bonne chance {$playerName} !"; // Chaîne avec interpolation de variable entre {}
        $messageType = 'success'; // Assignation du type de message pour le style CSS
    } else {
        // Bloc else : exécuté si les données ne sont pas valides
        header('Location: index.php'); // Fonction header() : redirection HTTP vers la page d'accueil
        exit; // Fonction exit : arrête l'exécution du script
    }
}

// Charger la partie en cours
// Condition pour vérifier si une partie est déjà en cours dans la session
if (isset($_SESSION['current_game'])) {
    // Fonction isset() : vérifie si la variable de session existe
    $game = unserialize($_SESSION['current_game']); // Fonction unserialize() : reconstruit l'objet Game depuis la chaîne stockée
} else {
    // Bloc else : aucune partie en cours, redirection vers l'accueil
    header('Location: index.php'); // Redirection HTTP
    exit; // Arrêt de l'exécution
}

// Traitement des actions de jeu
// Condition composée pour vérifier une action de retournement de carte
if (isset($_GET['action']) && $_GET['action'] === 'flip' && isset($_GET['card'])) {
    // Vérification de l'existence des paramètres 'action' et 'card' dans l'URL
    // Opérateur === : comparaison stricte de type et valeur
    
    $cardId = intval($_GET['card']); // Conversion de l'ID de carte en entier
    $result = $game->playCard($cardId); // Appel de méthode sur l'objet $game pour jouer une carte
    // La méthode playCard() retourne un tableau associatif avec le résultat
    
    // Condition pour vérifier si l'action a réussi
    if ($result['success']) {
        // Accès à la clé 'success' du tableau associatif retourné
        
        // Condition pour vérifier si c'est un test d'appariement
        if (isset($result['match'])) {
            // Vérification de l'existence de la clé 'match' dans le résultat
            
            // Condition pour savoir si les cartes correspondent
            if ($result['match']) {
                // Si les cartes correspondent (match = true)
                $message = $result['message']; // Récupération du message de succès
                $messageType = 'success'; // Type de message pour style CSS vert
            } else {
                // Si les cartes ne correspondent pas (match = false)
                $message = $result['message']; // Récupération du message d'information
                $messageType = 'info'; // Type de message pour style CSS bleu
                
                // Pour les cartes non appariées, on va les cacher après un délai simulé
                // Condition pour vérifier s'il faut cacher les cartes
                if (isset($result['hideAfterDelay'])) {
                    // Sauvegarder l'état puis rediriger pour cacher les cartes
                    $_SESSION['current_game'] = serialize($game); // Sauvegarde de l'objet modifié en session
                    header("Location: game.php?action=hide_cards"); // Redirection avec paramètre d'action
                    exit; // Arrêt immédiat pour éviter l'exécution du code suivant
                }
            }
            
            // Condition pour vérifier si le jeu est terminé
            if ($result['gameOver']) {
                // Accès à la clé 'gameOver' du tableau de résultat
                $message = "🎉 Félicitations ! Vous avez terminé le jeu !"; // Message de victoire avec emoji
                $messageType = 'success'; // Type succès pour style CSS
            }
        } else {
            // Cas où il n'y a pas de test d'appariement (première carte retournée)
            $message = $result['message']; // Message informatif
            $messageType = 'info'; // Type informatif
        }
    } else {
        // Cas où l'action a échoué (carte déjà retournée, etc.)
        $message = $result['message']; // Message d'erreur
        $messageType = 'error'; // Type erreur pour style CSS rouge
    }
    
    $_SESSION['current_game'] = serialize($game); // Sauvegarde systématique de l'état du jeu
}

// Action pour cacher les cartes non appariées
// Condition pour traiter l'action de masquage des cartes
if (isset($_GET['action']) && $_GET['action'] === 'hide_cards') {
    // Vérification du paramètre d'action 'hide_cards' dans l'URL
    
    $game->hideFlippedCards(); // Appel de méthode sur l'objet pour cacher les cartes retournées non appariées
    $_SESSION['current_game'] = serialize($game); // Sauvegarde de l'état modifié en session
    $message = "Les cartes ne correspondent pas et ont été cachées."; // Message informatif pour l'utilisateur
    $messageType = 'info'; // Type de message informatif
}

// Action pour quitter la partie
// Condition pour traiter l'action de quitter la partie en cours
if (isset($_GET['action']) && $_GET['action'] === 'quit') {
    // Vérification du paramètre d'action 'quit' dans l'URL
    
    unset($_SESSION['current_game']); // Fonction unset() : supprime la partie en cours de la session
    header('Location: index.php'); // Redirection vers la page d'accueil
    exit; // Arrêt de l'exécution du script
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
    <title>Memory Game - Partie en cours</title>
    <!-- Titre de la page affiché dans l'onglet du navigateur -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Lien vers la feuille de style CSS externe -->
    <?php if (isset($_GET['action']) && $_GET['action'] === 'hide_cards'): ?>
        <!-- Condition PHP pour afficher une balise meta conditionnelle -->
        <!-- Syntaxe alternative PHP avec : au lieu d'accolades -->
        <!-- Auto-refresh après 2 secondes pour masquer le message -->
        <meta http-equiv="refresh" content="2;url=game.php">
        <!-- Métadonnée HTML pour redirection automatique après 2 secondes -->
        <!-- http-equiv="refresh" : équivalent d'en-tête HTTP pour rafraîchissement -->
        <!-- content="2;url=game.php" : délai de 2 secondes puis redirection -->
    <?php endif; ?>
    <!-- Fin de la condition PHP -->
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
                <a href="index.php" class="nav-link">Nouveau jeu</a>
                <!-- Lien vers la page d'accueil pour nouveau jeu -->
                <a href="leaderboard.php" class="nav-link">Classement</a>
                <!-- Lien vers la page de classement -->
                <a href="profile.php" class="nav-link">Profil</a>
                <!-- Lien vers la page de profil -->
            </nav>
        </header>

        <main>
            <!-- Section principale du contenu -->
            <div class="game-container">
                <!-- Conteneur spécifique au jeu avec classe CSS -->
                <div class="game-header">
                    <!-- En-tête du jeu -->
                    <h2>Partie en cours</h2>
                    <!-- Titre de niveau 2 -->
                    <div class="game-controls">
                        <!-- Conteneur pour les contrôles de jeu -->
                        <a href="index.php" class="btn btn-secondary">Nouveau jeu</a>
                        <!-- Lien vers nouveau jeu avec style de bouton secondaire -->
                        <a href="game.php?action=quit" class="btn btn-primary" 
                           onclick="return confirm('Êtes-vous sûr de vouloir quitter la partie ?')">
                           <!-- Lien pour quitter avec :
                                - Paramètre GET action=quit
                                - Fonction JavaScript confirm() pour confirmation
                                - return : contrôle si le lien est suivi selon la réponse -->
                           Quitter
                        </a>
                    </div>
                </div>

                <?php if (!empty($message)): ?>
                    <!-- Condition PHP pour afficher un message s'il existe -->
                    <!-- Fonction empty() avec négation ! : vérifie que la variable n'est pas vide -->
                    <div class="message <?php echo $messageType; ?>">
                        <!-- Conteneur de message avec classe CSS dynamique -->
                        <!-- echo : affiche le type de message (success, error, info) -->
                        <?php echo htmlspecialchars($message); ?>
                        <!-- Fonction htmlspecialchars() : convertit les caractères spéciaux pour sécurité XSS -->
                        <!-- echo : affiche le contenu du message -->
                    </div>
                <?php endif; ?>
                <!-- Fin de la condition d'affichage du message -->

                <?php echo $game->toHTML(); ?>
                <!-- Appel de méthode toHTML() sur l'objet $game -->
                <!-- Cette méthode génère le HTML du plateau de jeu -->
                <!-- echo : affiche directement le HTML retourné -->

                <?php if ($game->isGameOver()): ?>
                    <!-- Condition PHP pour afficher les actions de fin de partie -->
                    <!-- Appel de méthode isGameOver() qui retourne un booléen -->
                    <div style="text-align: center; margin-top: 30px;">
                        <!-- Conteneur centré avec style CSS inline -->
                        <h3>🎉 Partie terminée !</h3>
                        <!-- Titre de niveau 3 avec emoji fête -->
                        <p><a href="profile.php?player=<?php echo urlencode($game->getPlayerName()); ?>" class="btn btn-primary">Voir mon profil</a></p>
                        <!-- Lien vers le profil avec :
                             - Paramètre GET player= avec le nom du joueur
                             - Fonction urlencode() : encode le nom pour URL
                             - Méthode getPlayerName() : récupère le nom du joueur depuis l'objet -->
                    </div>
                <?php endif; ?>
                <!-- Fin de la condition de partie terminée -->
            </div>
            <!-- Fin du conteneur de jeu -->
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
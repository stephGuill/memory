<?php
// Ouverture de balise PHP pour exécuter du code PHP
session_start(); // Fonction PHP - Démarre une nouvelle session ou reprend une session existante

// Traitement du formulaire de nouvelle partie
// Condition composée pour vérifier si le formulaire a été soumis en POST et contient les données requises
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['playerName']) && isset($_POST['difficulty'])) {
    // Variable superglobale $_SERVER['REQUEST_METHOD'] : contient la méthode HTTP utilisée
    // Fonction isset() : vérifie si une variable existe et n'est pas null
    // Variable superglobale $_POST : contient les données envoyées via POST
    
    $playerName = trim($_POST['playerName']); // Fonction trim() : supprime les espaces en début/fin de chaîne
    $difficulty = intval($_POST['difficulty']); // Fonction intval() : convertit une valeur en entier
    
    // Condition pour valider que le nom du joueur n'est pas vide
    if (empty($playerName)) {
        // Fonction empty() : vérifie si une variable est vide
        $error = "Le nom du joueur est requis."; // Assignation d'un message d'erreur à la variable $error
    } elseif ($difficulty < 3 || $difficulty > 12) {
        // Condition elseif : vérification des limites de difficulté avec opérateurs de comparaison
        // Opérateur logique || : OU logique
        $error = "Le nombre de paires doit être entre 3 et 12."; // Message d'erreur pour difficulté invalide
    } else {
        // Bloc else : exécuté si toutes les validations passent
        // Rediriger vers la page de jeu avec les paramètres
        header("Location: game.php?new=1&player=" . urlencode($playerName) . "&difficulty=" . $difficulty);
        // Fonction header() : envoie un en-tête HTTP de redirection
        // Fonction urlencode() : encode une chaîne pour utilisation dans une URL
        // Opérateur de concaténation . : joint des chaînes de caractères
        exit; // Fonction exit : arrête l'exécution du script
    }
}
// Fermeture de balise PHP
?>
<!-- Fermeture de balise PHP et ouverture du HTML -->
<!DOCTYPE html>
<!-- Déclaration du type de document HTML5 -->
<html lang="fr">
<!-- Balise HTML racine avec attribut lang pour indiquer la langue française -->
<head>
    <!-- Section head contenant les métadonnées de la page -->
    <meta charset="UTF-8">
    <!-- Métadonnée définissant l'encodage des caractères -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Métadonnée pour le responsive design (adaptation aux mobiles) -->
    <title>Memory Game PHP</title>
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
            <!-- Titre principal de niveau 1 avec emoji -->
            <nav>
                <!-- Section de navigation -->
                <a href="index.php" class="nav-link active">Jouer</a>
                <!-- Lien de navigation vers la page actuelle avec classe CSS "active" -->
                <a href="leaderboard.php" class="nav-link">Classement</a>
                <!-- Lien de navigation vers la page de classement -->
                <a href="profile.php" class="nav-link">Profil</a>
                <!-- Lien de navigation vers la page de profil -->
            </nav>
        </header>

        <main>
            <!-- Section principale du contenu -->
            <?php if (isset($error)): ?>
                <!-- Condition PHP inline : vérifie si la variable $error existe -->
                <!-- Syntaxe alternative PHP avec : au lieu d'accolades -->
                <div class="message error">
                    <!-- Conteneur pour afficher les messages d'erreur -->
                    <?php echo htmlspecialchars($error); ?>
                    <!-- Fonction echo : affiche du contenu -->
                    <!-- Fonction htmlspecialchars() : convertit les caractères spéciaux en entités HTML (sécurité XSS) -->
                </div>
            <?php endif; ?>
            <!-- Fin de la condition PHP avec endif -->

            <div class="welcome-section">
                <!-- Section d'accueil avec classe CSS -->
                <h2>Bienvenue dans le Memory Game !</h2>
                <!-- Titre de niveau 2 -->
                <p>Testez votre mémoire en retrouvant les paires de cartes identiques.</p>
                <!-- Paragraphe de description -->
                <p>Version PHP pure</p>
                <!-- Paragraphe précisant la technologie utilisée -->
            </div>

            <div class="game-setup">
                <!-- Section de configuration du jeu -->
                <form action="index.php" method="POST" class="setup-form">
                    <!-- Formulaire HTML avec attributs :
                         - action : URL de destination des données
                         - method : méthode HTTP (POST)
                         - class : classe CSS pour le style -->
                    <div class="form-group">
                        <!-- Groupe de champs de formulaire -->
                        <label for="playerName">Nom du joueur :</label>
                        <!-- Étiquette associée au champ par l'attribut "for" -->
                        <input type="text" id="playerName" name="playerName" required 
                               placeholder="Entrez votre nom" maxlength="20"
                               value="<?php echo isset($_POST['playerName']) ? htmlspecialchars($_POST['playerName']) : ''; ?>">
                        <!-- Champ de saisie de texte avec attributs :
                             - type : type de champ (text)
                             - id : identifiant unique
                             - name : nom pour récupération en PHP
                             - required : champ obligatoire
                             - placeholder : texte d'aide
                             - maxlength : nombre max de caractères
                             - value : valeur avec opérateur ternaire PHP pour persistance -->
                        <!-- Opérateur ternaire ? : : condition ? valeur_si_vrai : valeur_si_faux -->
                    </div>

                    <div class="form-group">
                        <!-- Groupe pour le choix de difficulté -->
                        <label for="difficulty">Nombre de paires :</label>
                        <!-- Étiquette pour le menu déroulant -->
                        <select id="difficulty" name="difficulty" required>
                            <!-- Menu déroulant avec attribut required -->
                            <option value="3" <?php echo (isset($_POST['difficulty']) && $_POST['difficulty'] == 3) ? 'selected' : ''; ?>>
                                <!-- Option avec condition PHP pour sélection automatique -->
                                <!-- Opérateur de comparaison == : égalité -->
                                Facile (3 paires - 6 cartes)
                            </option>
                            <option value="6" <?php echo (!isset($_POST['difficulty']) || $_POST['difficulty'] == 6) ? 'selected' : ''; ?>>
                                <!-- Option par défaut avec opérateur logique ! (négation) et || (OU) -->
                                Normal (6 paires - 12 cartes)
                            </option>
                            <option value="8" <?php echo (isset($_POST['difficulty']) && $_POST['difficulty'] == 8) ? 'selected' : ''; ?>>
                                <!-- Option difficile avec même logique de sélection -->
                                Difficile (8 paires - 16 cartes)
                            </option>
                            <option value="10" <?php echo (isset($_POST['difficulty']) && $_POST['difficulty'] == 10) ? 'selected' : ''; ?>>
                                <!-- Option expert -->
                                Expert (10 paires - 20 cartes)
                            </option>
                            <option value="12" <?php echo (isset($_POST['difficulty']) && $_POST['difficulty'] == 12) ? 'selected' : ''; ?>>
                                <!-- Option maître (niveau maximum) -->
                                Maître (12 paires - 24 cartes)
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn start-btn">Commencer la partie</button>
                    <!-- Bouton de soumission du formulaire avec classes CSS -->
                </form>
            </div>

            <div class="info-section">
                <!-- Section d'informations sur le jeu -->
                <div class="info-card">
                    <!-- Carte d'information avec classe CSS -->
                    <h3>🎯 Objectif</h3>
                    <!-- Titre de niveau 3 avec emoji -->
                    <p>Retournez deux cartes à la fois pour trouver les paires identiques. 
                       Mémorisez leur position pour les retrouver plus rapidement !</p>
                    <!-- Paragraphe explicatif -->
                </div>

                <div class="info-card">
                    <!-- Deuxième carte d'information -->
                    <h3>🏆 Scoring</h3>
                    <!-- Titre avec emoji trophée -->
                    <p>Votre score dépend du nombre de mouvements et du temps mis. 
                       Moins vous faites d'erreurs, plus votre score sera élevé !</p>
                    <!-- Explication du système de scoring -->
                </div>

                <div class="info-card">
                    <!-- Troisième carte d'information -->
                    <h3>📊 Progression</h3>
                    <!-- Titre avec emoji graphique -->
                    <p>Suivez vos performances dans votre profil personnel et 
                       défiez les autres joueurs dans le classement global !</p>
                    <!-- Description des fonctionnalités de suivi -->
                </div>

                <div class="info-card">
                    <!-- Quatrième carte d'information -->
                    <h3>⚡ PHP Pure</h3>
                    <!-- Titre avec emoji éclair -->
                    <p>Cette version fonctionne entièrement en PHP sans JavaScript. 
                       Les données sont stockées en session PHP temporairement.</p>
                    <!-- Information technique sur l'implémentation -->
                </div>
            </div>

            <?php if (isset($_SESSION['scores']) && count($_SESSION['scores']) > 0): ?>
                <!-- Condition PHP pour afficher les options supplémentaires -->
                <!-- Vérifie si la variable de session 'scores' existe et contient des données -->
                <!-- Fonction count() : compte le nombre d'éléments dans un tableau -->
                <!-- Variable superglobale $_SESSION : contient les données de session -->
                <div style="text-align: center; margin-top: 40px;">
                    <!-- Conteneur avec style CSS inline -->
                    <h3>🎮 Reprendre une partie ou voir vos résultats</h3>
                    <!-- Titre de niveau 3 avec emoji manette -->
                    <p>
                        <!-- Paragraphe contenant les liens -->
                        <a href="leaderboard.php" class="btn btn-primary">Voir le classement</a>
                        <!-- Lien vers le classement avec classes CSS pour le style de bouton -->
                        <a href="profile.php" class="btn btn-secondary">Voir les profils</a>
                        <!-- Lien vers les profils avec style de bouton secondaire -->
                    </p>
                </div>
            <?php endif; ?>
            <!-- Fin de la condition PHP -->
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
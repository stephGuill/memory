<?php
/**
 * Script de test pour vérifier l'installation du Memory Game PHP
 * Version PHP pure sans JavaScript ni base de données
 */
// Commentaire de documentation multi-lignes (DocBlock)
// Décrit le but et les spécifications du script

// Activer l'affichage des erreurs pour les tests
ini_set('display_errors', 1); // Fonction ini_set() : modifie une directive de configuration PHP
// Premier paramètre 'display_errors' : nom de la directive
// Deuxième paramètre 1 : valeur (1 = activé, 0 = désactivé)

error_reporting(E_ALL); // Fonction error_reporting() : définit le niveau de rapport d'erreurs
// Constante E_ALL : rapporte tous les types d'erreurs et avertissements

$tests = []; // Initialisation d'un tableau vide pour stocker les résultats des tests
$allPassed = true; // Variable booléenne pour suivre le statut global des tests (initialisée à true)

// Test 1: Vérification de la version PHP
$phpVersion = PHP_VERSION; // Constante prédéfinie PHP_VERSION : contient la version actuelle de PHP
$phpVersionOk = version_compare($phpVersion, '7.4.0', '>=');
// Fonction version_compare() : compare deux versions
// Premier paramètre : version actuelle (variable)
// Deuxième paramètre : version minimale requise (string)
// Troisième paramètre : opérateur de comparaison '>=' (supérieur ou égal)
// Retourne true si la version actuelle >= 7.4.0, false sinon

$tests[] = [
    // Ajout d'un élément au tableau $tests (syntaxe [] = ajout à la fin)
    // Élément = tableau associatif avec les clés suivantes :
    'name' => "Version PHP ($phpVersion)", // Nom du test avec interpolation de variable
    'status' => $phpVersionOk, // Statut booléen du test (true/false)
    'message' => $phpVersionOk ? 'OK' : 'PHP 7.4+ requis' // Message conditionnel avec opérateur ternaire
];

if (!$phpVersionOk) $allPassed = false;
// Condition pour mettre à jour le statut global
// Opérateur ! : négation - si le test échoue
// Assignation : met $allPassed à false si un test échoue

// Test 2: Vérification des extensions PHP
$requiredExtensions = ['session']; // Tableau des extensions PHP requises pour le fonctionnement

foreach ($requiredExtensions as $ext) {
    // Boucle foreach pour itérer sur chaque extension requise
    // $ext : variable contenant le nom de l'extension courante
    
    $loaded = extension_loaded($ext); // Fonction extension_loaded() : vérifie si une extension PHP est chargée
    // Paramètre $ext : nom de l'extension à vérifier
    // Retourne true si chargée, false sinon
    
    $tests[] = [
        // Ajout du résultat du test d'extension au tableau
        'name' => "Extension PHP: $ext", // Nom du test avec interpolation de variable
        'status' => $loaded, // Statut booléen du chargement
        'message' => $loaded ? 'OK' : 'Extension manquante' // Message conditionnel
    ];
    
    if (!$loaded) $allPassed = false; // Mise à jour du statut global si extension manquante
}

// Test 3: Vérification des classes
$classes = ['Card', 'Game', 'ScoreManager']; // Tableau des classes requises pour le jeu

foreach ($classes as $class) {
    // Boucle pour tester chaque classe individuellement
    // $class : variable contenant le nom de la classe courante
    
    $file = "classes/$class.php"; // Construction du chemin du fichier avec concaténation
    $exists = file_exists($file); // Fonction file_exists() : vérifie l'existence d'un fichier
    // Retourne true si le fichier existe, false sinon
    
    // Condition pour tester le chargement de la classe si le fichier existe
    if ($exists) {
        try {
            // Bloc try-catch pour gestion des erreurs de chargement
            require_once $file; // Directive require_once : charge le fichier une seule fois
            $classExists = class_exists($class); // Fonction class_exists() : vérifie si une classe est définie
            // Retourne true si la classe existe en mémoire, false sinon
        } catch (Exception $e) {
            // Bloc catch : capture les exceptions lors du chargement
            // $e : objet Exception contenant les détails de l'erreur
            $classExists = false; // Marque la classe comme non fonctionnelle en cas d'erreur
        }
    } else {
        // Bloc else : fichier n'existe pas
        $classExists = false; // Classe ne peut pas exister sans fichier
    }
    
    $tests[] = [
        // Ajout du résultat du test de classe
        'name' => "Classe: $class", // Nom du test
        'status' => $exists && $classExists, // Statut combiné : fichier ET classe doivent exister
        // Opérateur logique && : ET - les deux conditions doivent être vraies
        'message' => $exists ? ($classExists ? 'OK' : 'Classe non trouvée') : 'Fichier manquant'
        // Opérateurs ternaires imbriqués pour message détaillé selon le type d'erreur
    ];
    
    if (!($exists && $classExists)) $allPassed = false;
    // Condition avec parenthèses pour clarifier la logique
    // Négation de (existence ET classe valide) = échec du test
}

// Test 4: Test de création de jeu
try {
    // Bloc try : tentative d'exécution du code pouvant générer des erreurs
    $game = new Game('TestPlayer', 6); // Instanciation d'un objet Game avec constructeur
    // Premier paramètre : nom du joueur de test (string)
    // Deuxième paramètre : niveau de difficulté (integer)
    
    $gameWorks = true; // Variable de statut : création réussie
    $gameMessage = 'OK'; // Message de succès
} catch (Exception $e) {
    // Bloc catch : gestion des exceptions lors de la création
    // $e : objet Exception capturé automatiquement
    
    $gameWorks = false; // Marque le test comme échoué
    $gameMessage = 'Erreur: ' . $e->getMessage(); // Construction du message d'erreur
    // Méthode getMessage() : récupère le message de l'exception
    // Opérateur de concaténation . : joint les chaînes
    
    $allPassed = false; // Mise à jour du statut global
}

$tests[] = [
    // Ajout du résultat du test de création de jeu
    'name' => 'Création de jeu', // Nom descriptif du test
    'status' => $gameWorks, // Statut booléen du test
    'message' => $gameMessage // Message détaillé (succès ou erreur)
];

// Test 5: Test de gestion des scores
try {
    // Bloc try pour tester la classe ScoreManager
    session_start(); // Fonction session_start() : démarre une session PHP (requis pour ScoreManager)
    $scoreManager = new ScoreManager(); // Instanciation d'un objet ScoreManager
    $scoreWorks = true; // Marque le test comme réussi
    $scoreMessage = 'OK'; // Message de succès
} catch (Exception $e) {
    // Gestion des erreurs de création du ScoreManager
    $scoreWorks = false; // Test échoué
    $scoreMessage = 'Erreur: ' . $e->getMessage(); // Message d'erreur détaillé
    $allPassed = false; // Impact sur le statut global
}

$tests[] = [
    // Enregistrement du résultat du test ScoreManager
    'name' => 'Gestion des scores', // Nom du test
    'status' => $scoreWorks, // Statut booléen
    'message' => $scoreMessage // Message informatif
];

// Test 6: Test de session
try {
    // Bloc try pour tester le fonctionnement des sessions PHP
    if (session_status() === PHP_SESSION_NONE) {
        // Condition pour vérifier l'état de la session
        // Fonction session_status() : retourne l'état actuel de la session
        // Constante PHP_SESSION_NONE : aucune session active
        // Opérateur === : comparaison stricte (type et valeur)
        
        session_start(); // Démarre une session seulement si aucune n'est active
    }
    $_SESSION['test'] = 'value'; // Assignation d'une valeur de test dans la session
    // Variable superglobale $_SESSION : tableau associatif des données de session
    
    $sessionWorks = isset($_SESSION['test']); // Fonction isset() : vérifie si la clé existe dans la session
    // Test de lecture pour confirmer que l'écriture a fonctionné
    
    $sessionMessage = $sessionWorks ? 'OK' : 'Échec de sauvegarde session';
    // Opérateur ternaire pour message conditionnel selon le résultat
    
    unset($_SESSION['test']); // Fonction unset() : supprime la variable de test de la session
    // Nettoyage après test pour ne pas polluer la session
} catch (Exception $e) {
    // Gestion des erreurs de manipulation de session
    $sessionWorks = false; // Test échoué
    $sessionMessage = 'Erreur: ' . $e->getMessage(); // Message d'erreur détaillé
    $allPassed = false; // Impact sur le statut global
}

$tests[] = [
    // Enregistrement du résultat du test de session
    'name' => 'Gestion de session', // Nom descriptif
    'status' => $sessionWorks, // Statut booléen du test
    'message' => $sessionMessage // Message informatif
];

// Test 7: Vérification des fichiers CSS
$cssFile = 'css/style.css'; // Chemin vers le fichier CSS principal
$cssExists = file_exists($cssFile); // Fonction file_exists() : vérifie l'existence du fichier CSS

$tests[] = [
    // Enregistrement du test de fichier CSS
    'name' => 'Fichier CSS', // Nom du test
    'status' => $cssExists, // Statut basé sur l'existence du fichier
    'message' => $cssExists ? 'OK' : 'Fichier CSS manquant' // Message conditionnel
];

if (!$cssExists) $allPassed = false; // Impact sur le statut global si CSS manquant

// Test 8: Test de simulation de jeu
if ($gameWorks) {
    // Condition : teste la simulation seulement si la création de jeu fonctionne
    try {
        // Bloc try pour tester la logique de jeu
        // Simuler quelques coups
        $result1 = $game->playCard(0); // Appel de méthode playCard() avec ID de carte 0
        // Variable $game créée dans le test précédent
        
        $result2 = $game->playCard(1); // Deuxième coup avec ID de carte 1
        // Test de séquence de jeu
        
        $simulationWorks = isset($result1['success']) && isset($result2['success']);
        // Vérification que les deux appels retournent des résultats avec clé 'success'
        // Fonction isset() : vérifie l'existence des clés dans les tableaux retournés
        // Opérateur && : ET logique - les deux résultats doivent être valides
        
        $simulationMessage = $simulationWorks ? 'OK' : 'Échec simulation';
        // Message conditionnel selon le succès de la simulation
    } catch (Exception $e) {
        // Gestion des erreurs pendant la simulation
        $simulationWorks = false; // Test échoué
        $simulationMessage = 'Erreur: ' . $e->getMessage(); // Message d'erreur détaillé
        $allPassed = false; // Impact sur le statut global
    }
} else {
    // Bloc else : la création de jeu a échoué, simulation impossible
    $simulationWorks = false; // Test échoué par dépendance
    $simulationMessage = 'Jeu non fonctionnel'; // Message explicatif
    $allPassed = false; // Impact sur le statut global
}

$tests[] = [
    // Enregistrement du résultat du test de simulation
    'name' => 'Simulation de jeu', // Nom descriptif
    'status' => $simulationWorks, // Statut booléen
    'message' => $simulationMessage // Message informatif
];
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
    <title>Test d'installation - Memory Game PHP</title>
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
            <h1>🧪 Test d'Installation</h1>
            <!-- Titre principal de niveau 1 avec emoji tube à essai -->
            <nav>
                <!-- Section de navigation -->
                <a href="index.php" class="nav-link">Jouer</a>
                <!-- Lien vers la page d'accueil/jeu -->
                <a href="leaderboard.php" class="nav-link">Classement</a>
                <!-- Lien vers la page de classement -->
                <a href="profile.php" class="nav-link">Profil</a>
                <!-- Lien vers la page de profil -->
            </nav>
        </header>

        <main>
            <!-- Section principale du contenu -->
            <div style="max-width: 800px; margin: 0 auto;">
                <!-- Conteneur avec style CSS inline pour limiter la largeur et centrer -->
                <h2 style="text-align: center; color: #4a5568; margin-bottom: 30px;">
                    <!-- Titre de niveau 2 centré avec style inline -->
                    Memory Game PHP - Vérification d'Installation
                </h2>
                
                <div style="text-align: center; padding: 30px; margin: 30px 0; border-radius: 15px; font-size: 1.2rem; font-weight: 600; <?php echo $allPassed ? 'background: linear-gradient(45deg, #48bb78, #38a169); color: white;' : 'background: linear-gradient(45deg, #f56565, #e53e3e); color: white;'; ?>">
                    <!-- Conteneur avec style CSS dynamique basé sur le résultat des tests -->
                    <!-- Opérateur ternaire PHP dans le style : couleur verte si succès, rouge si échec -->
                    <!-- echo : affiche le style CSS conditionnel -->
                    <!-- Dégradés CSS (linear-gradient) pour effet visuel -->
                    
                    <?php if ($allPassed): ?>
                        <!-- Condition PHP pour affichage conditionnel du message -->
                        ✅ Tous les tests sont passés ! L'installation est correcte.
                        <!-- Message de succès avec emoji coche -->
                    <?php else: ?>
                        <!-- Bloc else pour les échecs -->
                        ❌ Certains tests ont échoué. Vérifiez les erreurs ci-dessous.
                        <!-- Message d'erreur avec emoji croix -->
                    <?php endif; ?>
                    <!-- Fin de la condition d'affichage -->
                </div>
                
                <?php foreach ($tests as $test): ?>
                    <!-- Boucle foreach pour afficher chaque résultat de test -->
                    <!-- $test : variable contenant les données d'un test (tableau associatif) -->
                    <!-- Syntaxe alternative PHP avec : au lieu d'accolades -->
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; margin: 10px 0; border-radius: 10px; background: #f7fafc; border-left: 4px solid <?php echo $test['status'] ? '#48bb78' : '#f56565'; ?>;">
                        <!-- Conteneur de test avec style CSS inline utilisant Flexbox -->
                        <!-- display: flex : disposition flexible -->
                        <!-- justify-content: space-between : espacement maximal entre éléments -->
                        <!-- align-items: center : centrage vertical -->
                        <!-- border-left avec couleur conditionnelle : vert si succès, rouge si échec -->
                        <!-- echo avec opérateur ternaire : couleur dynamique selon le statut -->
                        
                        <div style="font-weight: 600; color: #4a5568;">
                            <!-- Conteneur pour le nom du test avec style gras -->
                            <?php echo htmlspecialchars($test['name']); ?>
                            <!-- Affichage sécurisé du nom du test -->
                            <!-- Fonction htmlspecialchars() : protection contre XSS -->
                            <!-- Accès à la clé 'name' du tableau associatif $test -->
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <!-- Conteneur pour le statut et message avec espacement (gap) -->
                            <span style="font-size: 1.2rem;">
                                <!-- Élément span pour l'emoji de statut -->
                                <?php echo $test['status'] ? '✅' : '❌'; ?>
                                <!-- Opérateur ternaire : emoji coche si succès, croix si échec -->
                                <!-- Accès à la clé 'status' du tableau $test -->
                            </span>
                            
                            <span style="font-size: 0.9rem; color: #718096;">
                                <!-- Élément span pour le message avec style plus petit et gris -->
                                <?php echo htmlspecialchars($test['message']); ?>
                                <!-- Affichage sécurisé du message détaillé -->
                                <!-- Accès à la clé 'message' du tableau $test -->
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
                <!-- Fin de la boucle d'affichage des tests -->
                
                <div style="background: #f7fafc; padding: 20px; border-radius: 10px; margin-top: 30px; font-family: monospace; font-size: 0.9rem;">
                    <!-- Conteneur d'informations système avec style de police monospace -->
                    <strong>Informations système :</strong><br>
                    <!-- Titre en gras avec saut de ligne HTML -->
                    
                    PHP Version: <?php echo PHP_VERSION; ?><br>
                    <!-- Affichage de la version PHP avec constante prédéfinie -->
                    
                    Server Software: <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?><br>
                    <!-- Affichage du logiciel serveur web -->
                    <!-- Variable superglobale $_SERVER : informations sur l'environnement serveur -->
                    <!-- Opérateur null coalescing ?? : 'Unknown' si la clé n'existe pas -->
                    
                    Document Root: <?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'; ?><br>
                    <!-- Affichage du répertoire racine du serveur web -->
                    
                    Script Path: <?php echo __FILE__; ?><br>
                    <!-- Affichage du chemin absolu du script actuel -->
                    <!-- Constante magique __FILE__ : chemin complet du fichier courant -->
                    
                    Current Time: <?php echo date('Y-m-d H:i:s'); ?><br>
                    <!-- Affichage de la date/heure actuelle -->
                    <!-- Fonction date() : formate la date selon le motif donné -->
                    <!-- Format 'Y-m-d H:i:s' : année-mois-jour heure:minute:seconde -->
                    
                    Session Status: <?php echo session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive'; ?>
                    <!-- Affichage du statut de session -->
                    <!-- Fonction session_status() : retourne l'état de la session -->
                    <!-- Constante PHP_SESSION_ACTIVE : session active -->
                    <!-- Opérateur ternaire pour message lisible -->
                </div>
                
                <div style="text-align: center; margin-top: 30px;">
                    <!-- Conteneur centré pour les boutons d'action -->
                    <?php if ($allPassed): ?>
                        <!-- Condition pour afficher bouton de jeu si tous tests passés -->
                        <a href="index.php" class="btn btn-primary">🎮 Commencer à jouer</a>
                        <!-- Lien vers le jeu avec style de bouton principal et emoji manette -->
                    <?php else: ?>
                        <!-- Bloc else si des tests ont échoué -->
                        <button onclick="window.location.reload()" class="btn btn-secondary">🔄 Relancer les tests</button>
                        <!-- Bouton JavaScript pour recharger la page -->
                        <!-- Attribut onclick : gestionnaire d'événement JavaScript -->
                        <!-- window.location.reload() : méthode JavaScript de rechargement -->
                    <?php endif; ?>
                    <!-- Fin de la condition d'affichage des boutons -->
                    
                    <a href="README.php" class="btn btn-secondary">📖 Documentation</a>
                    <!-- Lien vers documentation avec emoji livre (toujours affiché) -->
                </div>

                <div style="background: linear-gradient(45deg, #667eea, #764ba2); color: white; padding: 25px; border-radius: 15px; text-align: center; margin-top: 30px;">
                    <!-- Conteneur de caractéristiques avec dégradé CSS -->
                    <!-- background: linear-gradient : dégradé linéaire à 45 degrés -->
                    <!-- Couleurs du bleu vers le violet pour effet visuel attractif -->
                    
                    <h3>📋 Caractéristiques de cette version</h3>
                    <!-- Titre de niveau 3 avec emoji presse-papiers -->
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
                        <!-- Grille CSS responsive avec Grid Layout -->
                        <!-- grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) : -->
                        <!-- - repeat() : répète le motif automatiquement -->
                        <!-- - auto-fit : ajuste le nombre de colonnes selon l'espace -->
                        <!-- - minmax(200px, 1fr) : largeur min 200px, max fraction disponible -->
                        <!-- gap: 15px : espacement entre éléments de grille -->
                        
                        <div>
                            <!-- Premier élément de grille -->
                            <strong>✅ PHP Pur</strong><br>
                            <!-- Titre en gras avec emoji coche -->
                            Aucun JavaScript requis
                            <!-- Description de la caractéristique -->
                        </div>
                        
                        <div>
                            <!-- Deuxième élément -->
                            <strong>💾 Session Storage</strong><br>
                            <!-- Titre avec emoji disquette -->
                            Données stockées en session
                            <!-- Explication du stockage -->
                        </div>
                        
                        <div>
                            <!-- Troisième élément -->
                            <strong>🎯 Fonctionnalités</strong><br>
                            <!-- Titre avec emoji cible -->
                            Jeu complet avec scores
                            <!-- Description des fonctionnalités -->
                        </div>
                        
                        <div>
                            <!-- Quatrième élément -->
                            <strong>📱 Responsive</strong><br>
                            <!-- Titre avec emoji smartphone -->
                            Compatible tous écrans
                            <!-- Description de la compatibilité */
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fin du conteneur principal de contenu -->
        </main>
        <!-- Fin de la section principale -->

        <footer>
            <!-- Pied de page -->
            <p>&copy; 2025 Memory Game PHP - Version Pure</p>
            <!-- Paragraphe avec symbole copyright et informations -->
        </footer>
    </div>
    <!-- Fin du conteneur principal -->
</body>
<!-- Fin du corps de la page -->
</html>
<!-- Fin du document HTML -->
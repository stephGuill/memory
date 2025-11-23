<?php
// Ouverture de balise PHP pour définir une classe

/**
 * Classe ScoreManager - Gère les scores et classements en session
 * Version PHP pure sans fichiers JSON
 */
// Commentaire de documentation (DocBlock) décrivant la classe
// Classe utilitaire dédiée à la gestion des données de jeu

class ScoreManager {
    // Déclaration de classe avec mot-clé 'class'
    // Nom de classe 'ScoreManager' suivant la convention PascalCase
    // Pas de propriétés déclarées : utilise directement $_SESSION
    
    public function __construct() {
        // Méthode constructeur : initialise l'environnement de session
        // Appelée automatiquement lors de new ScoreManager()
        // Garantit que la session est active avant toute opération
        
        if (session_status() === PHP_SESSION_NONE) {
            // Condition : vérifie si aucune session n'est active
            // Fonction session_status() : retourne l'état de la session
            // Constante PHP_SESSION_NONE : aucune session démarrée
            // Opérateur === : comparaison stricte (type et valeur)
            
            session_start(); // Démarre une nouvelle session PHP si nécessaire
        }
        
        $this->initializeSession(); // Appel de méthode privée pour initialiser les structures de données
    }
    
    /**
     * Initialise les données de session
     */
    // Documentation de la méthode d'initialisation
    
    private function initializeSession() {
        // Méthode privée : prépare les structures de données en session
        // Garantit l'existence des tableaux nécessaires
        // Appelée uniquement depuis le constructeur
        
        if (!isset($_SESSION['scores'])) {
            // Condition : vérifie si le tableau des scores n'existe pas
            // Fonction isset() : teste l'existence d'une clé dans $_SESSION
            // Opérateur ! : négation logique (si n'existe pas)
            
            $_SESSION['scores'] = []; // Initialise un tableau vide pour les scores
        }
        
        if (!isset($_SESSION['players'])) {
            // Condition similaire pour les données des joueurs
            $_SESSION['players'] = []; // Initialise un tableau vide pour les statistiques des joueurs
        }
        
        // Variable superglobale $_SESSION : stockage persistant entre les pages
    }
    
    /**
     * Récupère tous les scores
     */
    // Documentation de la méthode d'accès aux scores
    
    public function getScores() {
        // Méthode publique : getter pour tous les scores enregistrés
        // Retourne un tableau de tous les scores de toutes les parties
        
        return $_SESSION['scores'] ?? [];
        // Opérateur null coalescing ?? : retourne le tableau ou [] si n'existe pas
        // Protection contre les erreurs si la session n'est pas initialisée
        // Retourne toujours un tableau (vide ou rempli)
    }
    
    /**
     * Récupère tous les joueurs
     */
    // Documentation de la méthode d'accès aux joueurs
    
    public function getPlayers() {
        // Méthode publique : getter pour toutes les statistiques des joueurs
        // Retourne un tableau associatif indexé par nom de joueur
        
        return $_SESSION['players'] ?? [];
        // Même logique de protection que getScores()
        // Garantit un retour de tableau même si session vide
    }
    
    /**
     * Récupère le top des meilleurs scores
     */
    // Documentation de la méthode de classement
    
    public function getTopScores($limit = 10) {
        // Méthode publique avec paramètre optionnel
        // Paramètre $limit : nombre maximum de scores à retourner (défaut 10)
        // Retourne les meilleurs scores triés par ordre décroissant
        
        $scores = $this->getScores(); // Récupération de tous les scores via getter
        
        // Trier par score décroissant
        // Commentaire expliquant l'algorithme de tri
        
        usort($scores, function($a, $b) {
            // Fonction usort() : tri d'un tableau avec fonction de comparaison personnalisée
            // Paramètres : tableau à trier, fonction de comparaison (closure/fonction anonyme)
            // La fonction de comparaison reçoit deux éléments $a et $b à comparer
            
            return $b['score'] - $a['score'];
            // Logique de comparaison : $b - $a pour ordre décroissant
            // Si résultat positif : $b > $a, donc $b avant $a
            // Si résultat négatif : $b < $a, donc $a avant $b
            // Accès aux clés 'score' des tableaux associatifs
        });
        
        return array_slice($scores, 0, $limit);
        // Fonction array_slice() : extrait une portion du tableau
        // Premier paramètre : tableau source (déjà trié)
        // Deuxième paramètre : index de début (0 = premier élément)
        // Troisième paramètre : nombre d'éléments à extraire
        // Retourne les N meilleurs scores
    }
    
    /**
     * Récupère les statistiques d'un joueur
     */
    // Documentation de la méthode de recherche de joueur
    
    public function getPlayerStats($playerName) {
        // Méthode publique : récupère les statistiques agrégées d'un joueur spécifique
        // Paramètre $playerName : nom du joueur recherché (string)
        // Retourne les statistiques du joueur ou null si non trouvé
        
        $players = $this->getPlayers(); // Récupération de tous les joueurs via getter
        return $players[$playerName] ?? null;
        // Accès direct par clé dans le tableau associatif
        // Opérateur ?? : retourne null si le joueur n'existe pas
        // Pattern de recherche simple et efficace
    }
    
    /**
     * Récupère l'historique des scores d'un joueur
     */
    // Documentation de la méthode d'historique
    
    public function getPlayerHistory($playerName, $limit = 20) {
        // Méthode publique : récupère l'historique des parties d'un joueur
        // Paramètre $playerName : nom du joueur (obligatoire)
        // Paramètre $limit : nombre maximum de parties à retourner (défaut 20)
        // Retourne un tableau des parties triées par date décroissante
        
        $scores = $this->getScores(); // Récupération de tous les scores
        
        // Filtrer par joueur
        // Commentaire expliquant l'étape de filtrage
        
        $playerScores = array_filter($scores, function($score) use ($playerName) {
            // Fonction array_filter() : filtre un tableau selon un critère
            // Premier paramètre : tableau source à filtrer
            // Deuxième paramètre : fonction de test (closure)
            // Mot-clé 'use' : capture de variable externe dans la closure
            // $playerName est accessible dans la fonction grâce à 'use'
            
            return $score['player'] === $playerName;
            // Critère de filtrage : garde seulement les scores de ce joueur
            // Opérateur === : comparaison stricte des noms
            // Retourne true pour garder l'élément, false pour l'exclure
        });
        
        // Trier par date décroissante (les plus récents en premier)
        // Commentaire expliquant l'ordre de tri temporel
        
        usort($playerScores, function($a, $b) {
            // Tri avec fonction de comparaison personnalisée
            return strtotime($b['date']) - strtotime($a['date']);
            // Fonction strtotime() : convertit une chaîne de date en timestamp
            // Comparaison des timestamps : plus récent (grand) en premier
            // $b['date'] - $a['date'] : ordre décroissant (récent vers ancien)
        });
        
        return array_slice($playerScores, 0, $limit);
        // Limitation du nombre de résultats retournés
        // Extrait les N parties les plus récentes
    }
    
    /**
     * Récupère les meilleurs joueurs
     */
    // Documentation de la méthode de classement des joueurs
    
    public function getTopPlayers($limit = 10) {
        // Méthode publique : récupère les meilleurs joueurs selon leurs statistiques
        // Paramètre $limit : nombre maximum de joueurs à retourner (défaut 10)
        // Retourne un tableau des joueurs triés par meilleur score
        
        $players = $this->getPlayers(); // Récupération de toutes les statistiques
        
        // Trier par meilleur score
        // Commentaire expliquant le critère de tri
        
        uasort($players, function($a, $b) {
            // Fonction uasort() : tri associatif préservant les clés
            // Différent de usort() : garde les associations clé=>valeur
            // Important car les clés sont les noms des joueurs
            
            return $b['bestScore'] - $a['bestScore'];
            // Tri par meilleur score décroissant
            // Accès à la clé 'bestScore' des tableaux de statistiques
        });
        
        return array_slice($players, 0, $limit, true);
        // Fonction array_slice() avec quatrième paramètre
        // Paramètre true : préserve les clés associatives (noms des joueurs)
        // Essentiel pour maintenir l'association nom=>statistiques
    }
    
    /**
     * Vérifie si un joueur existe
     */
    // Documentation de la méthode de vérification d'existence
    
    public function playerExists($playerName) {
        // Méthode publique : teste l'existence d'un joueur dans les données
        // Paramètre $playerName : nom du joueur à vérifier
        // Retourne un booléen (true si existe, false sinon)
        
        $players = $this->getPlayers(); // Récupération des données joueurs
        return isset($players[$playerName]);
        // Fonction isset() : teste l'existence d'une clé dans le tableau
        // Méthode efficace pour vérifier la présence sans récupérer les données
    }
    
    /**
     * Formate le temps en minutes:secondes
     */
    // Documentation de la méthode utilitaire de formatage
    
    public static function formatTime($seconds) {
        // Méthode statique publique : utilisable sans instancier la classe
        // Mot-clé 'static' : méthode de classe plutôt que d'instance
        // Paramètre $seconds : durée en secondes à formater (entier)
        // Retourne une chaîne formatée "MM:SS"
        
        $minutes = floor($seconds / 60); // Calcul des minutes complètes
        // Fonction floor() : partie entière de la division
        // Division par 60 : conversion secondes -> minutes
        
        $seconds = $seconds % 60; // Calcul des secondes restantes
        // Opérateur % (modulo) : reste de la division
        // Exemple : 125 % 60 = 5 (reste après avoir retiré 2 minutes)
        
        return sprintf('%02d:%02d', $minutes, $seconds);
        // Fonction sprintf() : formatage de chaîne avec motif
        // '%02d' : nombre entier sur 2 chiffres avec zéro de remplissage
        // Exemple : 5 devient "05", 12 reste "12"
        // Format final : "MM:SS" (ex: "02:35" pour 2 minutes 35 secondes)
    }
    
    /**
     * Génère le HTML du classement
     */
    // Documentation de la méthode de génération d'interface
    
    public function getLeaderboardHTML() {
        // Méthode publique : génère l'interface HTML complète du classement
        // Retourne une chaîne HTML prête à afficher
        // Combine données et présentation (pattern de génération de vue)
        
        $topScores = $this->getTopScores(); // Récupération des meilleurs scores
        
        $html = "<div class='leaderboard'>"; // Ouverture du conteneur principal
        $html .= "<h2>🏆 Top 10 des Meilleurs Scores</h2>"; // Titre avec emoji trophée
        // Opérateur .= : concaténation et assignation
        
    if (empty($topScores)) {
            // Condition : gestion du cas sans données
            // Fonction empty() : vérifie si le tableau est vide
            
            $html .= "<p class='no-data'>Aucun score enregistré pour le moment.</p>";
            // Message informatif avec classe CSS spécifique
            $html .= "<p><a href='index.php' class='btn'>Commencer à jouer</a></p>";
            // Lien d'appel à l'action pour démarrer une partie
        } else {
            // Bloc else : génération du tableau de scores avec conteneur responsive
            // Ajout d'un wrapper pour permettre le scroll horizontal sur mobile
            $html .= "<div class='table-responsive stacked-table'>"; // wrapper responsive + mode empilé mobile
            $html .= "<table class='leaderboard-table scores-table' aria-label='Classement des meilleurs scores'>";
            // Ouverture du tableau HTML avec classe CSS
            $html .= "<thead><tr><th>Rang</th><th>Joueur</th><th>Score</th><th>Mouvements</th><th>Temps</th><th>Difficulté</th><th>Date</th></tr></thead>";
            // En-tête du tableau avec toutes les colonnes nécessaires
            $html .= "<tbody>"; // Ouverture du corps du tableau
            
            foreach ($topScores as $index => $score) {
                // Boucle foreach : génère une ligne pour chaque score
                // $index : position dans le tableau (0, 1, 2...)
                // $score : tableau associatif contenant les données du score
                
                $rank = $index + 1; // Calcul du rang (index + 1 car commence à 0)
                $medal = $rank <= 3 ? ['🥇', '🥈', '🥉'][$rank - 1] : $rank;
                // Opérateur ternaire pour affichage conditionnel
                // Si rang <= 3 : affiche médaille depuis tableau littéral
                // Sinon : affiche le numéro de rang
                // Accès par index [$rank - 1] car tableau commence à 0
                
                $time = self::formatTime($score['time']);
                // Appel de méthode statique pour formater le temps
                // Mot-clé 'self' : référence à la classe courante
                // Conversion secondes -> format "MM:SS"
                
                $date = date('d/m/Y', strtotime($score['date']));
                // Formatage de la date pour affichage
                // strtotime() : conversion chaîne -> timestamp
                // date() : formatage timestamp -> chaîne lisible (jour/mois/année)
                
                $html .= "<tr>"; // Ouverture de ligne de tableau
                $html .= "<td class='rank' data-label='Rang'>$medal</td>"; // Cellule rang avec médaille/numéro + data-label
                $html .= "<td class='player' data-label='Joueur'><a href='profile.php?player=" . urlencode($score['player']) . "'>{$score['player']}</a></td>";
                // Cellule joueur avec lien vers profil
                // urlencode() : encodage du nom pour URL sécurisée
                // Interpolation {$score['player']} pour affichage du nom
                $html .= "<td class='score' data-label='Score'>{$score['score']}</td>"; // Cellule score
                $html .= "<td class='moves' data-label='Mouvements'>{$score['moves']}</td>"; // Cellule mouvements
                $html .= "<td class='time' data-label='Temps'>$time</td>"; // Cellule temps formaté
                $html .= "<td class='difficulty' data-label='Difficulté'>{$score['difficulty']} paires</td>"; // Cellule difficulté
                $html .= "<td class='date' data-label='Date'>$date</td>"; // Cellule date formatée
                $html .= "</tr>"; // Fermeture de ligne
            }
            
            $html .= "</tbody></table></div>"; // Fermeture du tableau + wrapper
        }
        
        $html .= "</div>"; // Fermeture du conteneur principal
        
        return $html; // Retour de la chaîne HTML complète
    }
    
    /**
     * Génère le HTML du profil joueur
     */
    // Documentation de la méthode de génération de profil utilisateur
    
    public function getPlayerProfileHTML($playerName) {
        // Méthode publique : génère l'interface HTML du profil d'un joueur
        // Paramètre $playerName : nom du joueur à afficher
        // Retourne HTML formaté avec statistiques et historique
        
        $stats = $this->getPlayerStats($playerName);
        // Récupération des statistiques complètes du joueur
        // Utilise méthode getPlayerStats() définie précédemment
        
        $history = $this->getPlayerHistory($playerName);
        // Récupération de l'historique des parties du joueur
        // Tableau de tous les scores du joueur
        
        if (!$stats) {
            // Condition négative : gestion du cas joueur inexistant
            // Opérateur ! : négation logique
            
            return "<div class='profile'><p class='no-data'>Joueur '$playerName' non trouvé.</p></div>";
            // Retour immédiat avec message d'erreur
            // Interpolation '$playerName' pour affichage du nom recherché
        }
        
        $html = "<div class='profile'>"; // Ouverture du conteneur principal
        $html .= "<h2>👤 Profil de {$stats['name']}</h2>"; // Titre avec nom du joueur
        // Interpolation {$stats['name']} : insertion sécurisée du nom
        
        // Statistiques générales
        // Commentaire de section pour structurer le code
        
        $html .= "<div class='stats-grid'>"; // Grille pour affichage des statistiques
        
        $html .= "<div class='stat-card'>"; // Carte de statistique individuelle
        $html .= "<h3>Parties jouées</h3>"; // Titre de la métrique
        $html .= "<span class='stat-value'>{$stats['totalGames']}</span>"; // Valeur de la métrique
        $html .= "</div>"; // Fermeture de la carte
        
        $html .= "<div class='stat-card'>";
        $html .= "<h3>Meilleur score</h3>";
        $html .= "<span class='stat-value'>{$stats['bestScore']}</span>";
        // Affichage du score optimal atteint par le joueur
        $html .= "</div>";
        
        $html .= "<div class='stat-card'>";
        $html .= "<h3>Score moyen</h3>";
        $averageScore = $stats['totalGames'] > 0 ? round((int)$stats['totalScore'] / (int)$stats['totalGames']) : 0;
        // Calcul conditionnel du score moyen
        // Conversion explicite en entier avec (int) pour éviter les erreurs de type
        // Condition : évite la division par zéro si aucune partie
        // Opérateur ternaire : condition ? valeur_si_vrai : valeur_si_faux
        // Division totalScore / totalGames pour obtenir la moyenne
        // Fonction round() : arrondi à l'entier le plus proche
        
        $html .= "<span class='stat-value'>$averageScore</span>";
        $html .= "</div>";
        
        $html .= "<div class='stat-card'>";
        $html .= "<h3>Meilleur temps</h3>";
        $bestTime = $stats['bestTime'] !== PHP_INT_MAX ? self::formatTime($stats['bestTime']) : '--:--';
        // Gestion du temps optimal avec vérification de valeur par défaut
        // PHP_INT_MAX : constante représentant la valeur maximale des entiers
        // Utilisée comme valeur par défaut quand aucun temps n'est enregistré
        // Condition : si différent de max, formater, sinon afficher tirets
        // Appel formatTime() pour conversion secondes -> "MM:SS"
        
        $html .= "<span class='stat-value'>$bestTime</span>";
        $html .= "</div>";
        $html .= "</div>"; // Fermeture stats-grid
        
        // Historique récent
        // Commentaire de section pour l'affichage de l'historique
        
        if (!empty($history)) {
            // Condition : affichage conditionnel de l'historique
            // Fonction empty() : teste si le tableau est vide
            // Opérateur ! : négation pour "non vide"
            
            $html .= "<h3>Historique récent</h3>"; // Titre de section
            // Ajout d'un wrapper responsive permettant le scroll horizontal et le mode empilé mobile
            $html .= "<div class='table-responsive stacked-table'>"; 
            $html .= "<table class='history-table' aria-label='Historique des parties du joueur'>"; // Tableau d'historique accessible
            $html .= "<thead><tr><th>Score</th><th>Mouvements</th><th>Temps</th><th>Difficulté</th><th>Date</th></tr></thead>";
            // En-tête du tableau avec colonnes principales
            $html .= "<tbody>"; // Ouverture du corps du tableau
            
            foreach ($history as $game) {
                // Boucle foreach : affichage de chaque partie
                // $game : tableau associatif d'une partie individuelle
                
                $time = self::formatTime($game['time']);
                // Formatage du temps de la partie via méthode statique
                $date = date('d/m/Y H:i', strtotime($game['date']));
                // Formatage de la date avec heure
                // strtotime() : conversion chaîne -> timestamp
                // date() : formatage avec pattern jour/mois/année heures:minutes
                
                $html .= "<tr>"; // Ouverture de ligne
                $html .= "<td data-label='Score'>{$game['score']}</td>"; // Cellule score avec data-label
                $html .= "<td data-label='Mouvements'>{$game['moves']}</td>"; // Cellule mouvements
                $html .= "<td data-label='Temps'>$time</td>"; // Cellule temps formaté
                $html .= "<td data-label='Difficulté'>{$game['difficulty']} paires</td>"; // Cellule difficulté
                $html .= "<td data-label='Date'>$date</td>"; // Cellule date formatée
                $html .= "</tr>"; // Fermeture de ligne
            }
            
            $html .= "</tbody></table></div>"; // Fermeture du tableau + wrapper
        }
        
        $html .= "</div>"; // Fermeture du conteneur principal
        
        return $html; // Retour de la chaîne HTML complète
    }
    
    /**
     * Nettoie les données de session (limite le nombre d'entrées)
     */
    // Documentation de la méthode de maintenance des données
    
    public function cleanup() {
        // Méthode publique : optimise et nettoie les données de session
        // Évite l'accumulation excessive de données en mémoire
        // Améliore les performances en limitant la taille des tableaux
        
        // Garder seulement les 100 derniers scores
        // Commentaire expliquant la stratégie de limitation
        
        if (count($_SESSION['scores']) > 100) {
            // Condition : vérification du nombre d'éléments
            // Fonction count() : compte les éléments du tableau
            // Seuil de 100 : équilibre entre historique et performance
            
            $_SESSION['scores'] = array_slice($_SESSION['scores'], -100);
            // Fonction array_slice() avec index négatif
            // Paramètre -100 : garde les 100 derniers éléments
            // Supprime automatiquement les scores les plus anciens
            // Maintient l'ordre chronologique (les plus récents en fin)
        }
        
        // Supprimer les joueurs inactifs (sans partie depuis longtemps)
        // Commentaire expliquant une fonctionnalité future possible
        
        // Pour simplifier, on garde tout en session
        // Note d'implémentation : pas de nettoyage des joueurs inactifs
        // En production, on pourrait ajouter une logique de suppression
        // basée sur la date de dernière activité
    }
} // Fermeture de la classe ScoreManager
// Fin de la définition de la classe de gestion des scores
// Cette classe centralise toutes les opérations liées aux données de jeu
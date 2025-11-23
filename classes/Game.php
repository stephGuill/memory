<?php
// Ouverture de balise PHP pour définir une classe

require_once 'Card.php'; // Directive require_once : inclut la classe Card une seule fois
// Nécessaire car la classe Game utilise des objets Card

/**
 * Classe Game - Gère la logique du jeu Memory
 * Version PHP pure avec gestion des sessions
 */
// Commentaire de documentation (DocBlock) décrivant la classe principale

class Game {
    // Déclaration de classe avec mot-clé 'class'
    // Nom de classe 'Game' suivant la convention PascalCase
    
    private $cards;          // Propriété privée : tableau des cartes du jeu (array of Card objects)
    private $moves;          // Propriété privée : nombre de mouvements effectués (entier)
    private $matches;        // Propriété privée : nombre de paires trouvées (entier)
    private $gameStartTime;  // Propriété privée : timestamp de début de partie (entier)
    private $gameEndTime;    // Propriété privée : timestamp de fin de partie (entier ou null)
    private $playerName;     // Propriété privée : nom du joueur (string)
    private $difficulty;     // Propriété privée : nombre de paires à trouver (entier)
    private $flippedCards;   // Propriété privée : cartes actuellement retournées (array)
    private $gameId;         // Propriété privée : identifiant unique de la partie (string)
    private $score;          // Propriété privée : score calculé du joueur (entier)
    
    // Toutes les propriétés sont privées pour respecter l'encapsulation
    // Accès contrôlé via méthodes publiques (getters/setters)
    
    public function __construct($playerName, $pairs = 6) {
        // Méthode constructeur : méthode magique appelée à l'instanciation
        // Paramètre $playerName : nom du joueur (obligatoire)
        // Paramètre $pairs : nombre de paires avec valeur par défaut 6
        // Syntaxe = 6 : paramètre optionnel avec valeur par défaut
        
        $this->playerName = $playerName;     // Initialisation du nom du joueur
        $this->difficulty = $pairs;          // Stockage du niveau de difficulté
        $this->moves = 0;                    // Compteur de mouvements initialisé à zéro
        $this->matches = 0;                  // Compteur de paires trouvées à zéro
        $this->gameStartTime = time();       // Fonction time() : timestamp actuel en secondes
        $this->gameEndTime = null;           // Fin de partie non définie au départ
        $this->flippedCards = [];            // Tableau vide pour cartes retournées
        $this->gameId = uniqid();            // Fonction uniqid() : génère un identifiant unique
        $this->score = 0;                    // Score initial à zéro
        $this->initializeCards($pairs);      // Appel de méthode privée pour créer les cartes
        
        // $this : référence à l'instance courante
        // Initialisation complète de l'état du jeu
    }
    
    /**
     * Initialise et mélange les cartes
     */
    // Documentation de la méthode d'initialisation des cartes
    
    private function initializeCards($pairs) {
        // Méthode privée : accessible seulement depuis cette classe
        // Paramètre $pairs : nombre de paires de cartes à créer
        // Appelée uniquement depuis le constructeur
        
        $this->cards = []; // Initialisation du tableau de cartes (reset si nécessaire)
        $cardId = 0;       // Compteur pour les identifiants uniques des cartes
        
        // Créer les paires de cartes
        // Commentaire expliquant la logique de création de paires
        
        for ($i = 1; $i <= $pairs; $i++) {
            // Boucle for : itère de 1 jusqu'au nombre de paires
            // Variable $i : valeur logique des cartes (même valeur = paire)
            // Condition $i <= $pairs : continue tant que toutes les paires ne sont pas créées
            
            // Première carte de la paire
            $this->cards[] = new Card($cardId++, $i);
            // Instanciation d'un nouvel objet Card
            // Premier paramètre $cardId++ : identifiant unique (post-incrémentation)
            // Deuxième paramètre $i : valeur logique pour l'appariement
            // Syntaxe [] : ajoute l'objet à la fin du tableau
            
            // Deuxième carte de la paire
            $this->cards[] = new Card($cardId++, $i);
            // Même valeur $i pour former une paire
            // Identifiant différent avec $cardId++ pour distinguer les cartes
        }
        
        // Mélanger les cartes
        shuffle($this->cards);
        // Fonction shuffle() : mélange aléatoirement les éléments d'un tableau
        // Modifie directement le tableau (passage par référence)
        // Essentiel pour que les cartes ne soient pas dans un ordre prévisible
    }
    
    /**
     * Joue une carte
     */
    // Documentation de la méthode principale d'interaction
    
    public function playCard($cardId) {
        // Méthode publique : interface principale pour jouer une carte
        // Paramètre $cardId : identifiant de la carte à retourner
        // Retourne un tableau associatif avec le résultat de l'action
        
        if ($this->isGameOver()) {
            // Condition de garde : vérifie si le jeu est déjà terminé
            // Appel de méthode isGameOver() sur l'instance courante
            return ['success' => false, 'message' => 'Le jeu est terminé'];
            // Retour anticipé avec tableau associatif d'erreur
            // Empêche de jouer après la fin de partie
        }
        
        $card = $this->findCardById($cardId);
        // Appel de méthode privée pour récupérer l'objet Card correspondant
        // Variable $card contiendra l'objet Card ou null si non trouvé
        
        if (!$card || $card->isFlipped()) {
            // Condition composée avec opérateur OR logique ||
            // Première condition : !$card (carte non trouvée, null est falsy)
            // Deuxième condition : $card->isFlipped() (carte déjà retournée)
            // Logique : refuse les cartes invalides ou déjà visibles
            
            return ['success' => false, 'message' => 'Carte invalide ou déjà retournée'];
            // Retour d'erreur avec message explicatif
        }
        
        $card->flip(); // Appel de méthode sur l'objet Card pour retourner la carte
        $this->flippedCards[] = $card; // Ajout de la carte au tableau des cartes retournées
        
        // Si deux cartes sont retournées, vérifier la correspondance
        // Commentaire expliquant la logique de vérification des paires
        
        if (count($this->flippedCards) == 2) {
            // Condition : vérifie si exactement 2 cartes sont retournées
            // Fonction count() : compte les éléments du tableau
            // Opérateur == : comparaison d'égalité (2 cartes = temps de vérifier)
            
            $this->moves++; // Incrémentation du compteur de mouvements
            // Un mouvement = retourner 2 cartes pour tester une paire
            
            return $this->checkMatch(); // Appel de méthode privée pour vérifier l'appariement
            // Délègue la logique complexe de vérification à une méthode spécialisée
        }
        
        return ['success' => true, 'message' => 'Carte retournée', 'needRefresh' => true];
        // Retour de succès pour la première carte retournée
        // Clé 'needRefresh' : indique qu'un rafraîchissement d'affichage est nécessaire
    }
    
    /**
     * Vérifie si les deux cartes retournées correspondent
     */
    // Documentation de la méthode de vérification d'appariement
    
    private function checkMatch() {
        // Méthode privée : logique interne de vérification des paires
        // Appelée uniquement quand exactement 2 cartes sont retournées
        // Retourne un tableau associatif avec le résultat détaillé
        
        $card1 = $this->flippedCards[0]; // Première carte retournée (index 0)
        $card2 = $this->flippedCards[1]; // Deuxième carte retournée (index 1)
        // Accès direct aux éléments du tableau par index
        
        if ($card1->matches($card2)) {
            // Condition : appel de méthode matches() pour comparer les cartes
            // La méthode matches() de Card compare les valeurs logiques
            
            // Match trouvé
            // Commentaire indiquant le cas de succès
            
            $card1->setMatched(); // Marque la première carte comme appariée définitivement
            $card2->setMatched(); // Marque la deuxième carte comme appariée définitivement
            $this->matches++;     // Incrémente le compteur de paires trouvées
            $this->flippedCards = []; // Réinitialise le tableau des cartes retournées
            
            // Gestion de fin de partie si toutes les paires sont trouvées
            if ($this->isGameOver()) {
                // Condition : vérifie si c'était la dernière paire à trouver
                $this->gameEndTime = time(); // Enregistre le timestamp de fin de partie
                $this->calculateScore();     // Appel de méthode pour calculer le score final
                $this->saveScore();          // Appel de méthode pour sauvegarder en session
            }
            
            return [
                // Retour d'un tableau associatif détaillé pour le cas de succès
                'success' => true,                    // Indication de succès général
                'match' => true,                      // Indication spécifique d'appariement réussi
                'message' => 'Paire trouvée !',      // Message pour l'utilisateur
                'gameOver' => $this->isGameOver(),   // État de fin de partie (booléen)
                'needRefresh' => true                 // Indication de rafraîchissement nécessaire
            ];
        } else {
            // Bloc else : cas où les cartes ne correspondent pas
            // Pas de match - les cartes seront cachées lors du prochain rafraîchissement
            // Commentaire expliquant la stratégie de gestion des échecs
            
            return [
                // Retour pour cas d'échec d'appariement
                'success' => true,              // Succès technique (action valide)
                'match' => false,               // Échec spécifique d'appariement
                'message' => 'Pas de correspondance', // Message informatif
                'needRefresh' => true,          // Rafraîchissement nécessaire
                'hideAfterDelay' => true        // Indication de masquage différé des cartes
                // Note : les cartes restent temporairement visibles pour que le joueur les mémorise
            ];
        }
    }
    
    /**
     * Cache les cartes non appariées
     */
    // Documentation de la méthode de masquage des cartes
    
    public function hideFlippedCards() {
        // Méthode publique : appelée pour masquer les cartes après un échec d'appariement
        // Séparée de checkMatch() pour permettre un délai d'affichage
        
        foreach ($this->flippedCards as $card) {
            // Boucle foreach : itère sur toutes les cartes actuellement retournées
            // $card : variable contenant chaque objet Card du tableau
            
            $card->hide(); // Appel de méthode hide() sur chaque carte pour la remettre face cachée
        }
        
        $this->flippedCards = []; // Réinitialisation du tableau des cartes retournées
        // Tableau vide = aucune carte retournée, prêt pour le prochain coup
    }
    
    /**
     * Trouve une carte par son ID
     */
    // Documentation de la méthode de recherche de carte
    
    private function findCardById($cardId) {
        // Méthode privée utilitaire : recherche dans le tableau de cartes
        // Paramètre $cardId : identifiant de la carte recherchée
        // Retourne l'objet Card correspondant ou null si non trouvé
        
        foreach ($this->cards as $card) {
            // Boucle foreach : parcourt toutes les cartes du jeu
            // $card : variable contenant chaque objet Card du tableau
            
            if ($card->getId() == $cardId) {
                // Condition de comparaison : vérifie l'identifiant
                // Appel de méthode getId() sur l'objet Card
                // Opérateur == : comparaison d'égalité (conversion de type automatique)
                
                return $card; // Retour immédiat de l'objet trouvé
                // Sort de la boucle et de la méthode dès que trouvé
            }
        }
        
        return null; // Retour null si aucune carte ne correspond
        // Indique que l'identifiant est invalide
    }
    
    /**
     * Vérifie si le jeu est terminé
     */
    // Documentation de la méthode de vérification de fin de partie
    
    public function isGameOver() {
        // Méthode publique : vérifie l'état de fin de partie
        // Logique simple : jeu terminé quand toutes les paires sont trouvées
        // Retourne un booléen
        
        return $this->matches >= $this->difficulty;
        // Comparaison : nombre de paires trouvées >= nombre de paires total
        // Opérateur >= : supérieur ou égal
        // $this->matches : compteur de paires trouvées
        // $this->difficulty : nombre total de paires du jeu
    }
    
    /**
     * Calcule le score du joueur
     */
    // Documentation de la méthode de calcul de score
    
    private function calculateScore() {
        // Méthode privée : calcule le score final selon plusieurs critères
        // Appelée uniquement à la fin de partie
        // Utilise un algorithme de scoring avec bonus et pénalités
        
        if (!$this->isGameOver()) {
            // Condition de garde : calcul seulement si jeu terminé
            return; // Sortie anticipée sans calcul
        }
        
        $timeTaken = $this->gameEndTime - $this->gameStartTime;
        // Calcul du temps de jeu en secondes
        // Soustraction de timestamps : fin - début = durée
        
        $maxScore = 10000;        // Score de base maximum (constante)
        $penaltyPerMove = 50;     // Pénalité par mouvement supplémentaire
        $penaltyPerSecond = 10;   // Pénalité par seconde écoulée
        $difficultyBonus = $this->difficulty * 100; // Bonus selon la difficulté
        // Variables locales pour les paramètres de scoring
        
        $this->score = $maxScore + $difficultyBonus - ($this->moves * $penaltyPerMove) - ($timeTaken * $penaltyPerSecond);
        // Formule de calcul complexe :
        // Score = Base + Bonus difficulté - Pénalité mouvements - Pénalité temps
        // Opérateurs arithmétiques : + (addition), - (soustraction), * (multiplication)
        // Parenthèses pour ordre de calcul correct
        
        $this->score = max(100, $this->score); // Score minimum de 100
        // Fonction max() : retourne la plus grande valeur entre deux nombres
        // Garantit qu'aucun score ne peut être inférieur à 100
    }
    
    /**
     * Sauvegarde le score en session
     */
    // Documentation de la méthode de persistance des données
    
    private function saveScore() {
        // Méthode privée : sauvegarde les résultats de la partie en session PHP
        // Gère à la fois les scores individuels et les statistiques des joueurs
        // Utilise $_SESSION pour persistence entre les pages
        
        if (!isset($_SESSION['scores'])) {
            // Condition : initialise le tableau des scores s'il n'existe pas
            // Fonction isset() : vérifie l'existence de la clé dans $_SESSION
            $_SESSION['scores'] = []; // Initialisation d'un tableau vide
        }
        
        if (!isset($_SESSION['players'])) {
            // Condition : initialise le tableau des joueurs s'il n'existe pas
            $_SESSION['players'] = []; // Tableau associatif pour statistiques par joueur
        }
        
        $timeTaken = $this->gameEndTime - $this->gameStartTime;
        // Recalcul du temps de jeu (déjà fait dans calculateScore mais nécessaire ici)
        
        // Ajouter le score
        // Commentaire indiquant l'ajout d'un nouvel enregistrement de partie
        
        $_SESSION['scores'][] = [
            // Ajout d'un tableau associatif au tableau des scores
            // Syntaxe [] : ajoute à la fin du tableau
            'player' => $this->playerName,    // Nom du joueur
            'score' => $this->score,          // Score calculé
            'moves' => $this->moves,          // Nombre de mouvements
            'time' => $timeTaken,             // Temps de jeu en secondes
            'difficulty' => $this->difficulty, // Niveau de difficulté
            'date' => date('Y-m-d H:i:s')     // Date/heure de fin de partie formatée
            // Fonction date() : formate le timestamp actuel
        ];
        
        // Mettre à jour les statistiques du joueur
        // Commentaire expliquant la mise à jour des données agrégées
        
        if (!isset($_SESSION['players'][$this->playerName])) {
            // Condition : initialise les statistiques si nouveau joueur
            // Accès à une clé spécifique du tableau associatif
            
            $_SESSION['players'][$this->playerName] = [
                // Initialisation des statistiques par défaut
                'name' => $this->playerName,     // Nom du joueur
                'totalGames' => 0,               // Nombre total de parties
                'bestScore' => 0,                // Meilleur score obtenu
                'totalScore' => 0,               // Somme de tous les scores
                'bestTime' => PHP_INT_MAX,       // Meilleur temps (initialisé au maximum)
                'totalMoves' => 0                // Total des mouvements sur toutes les parties
                // Constante PHP_INT_MAX : plus grande valeur entière possible
            ];
        }
        
        $player = &$_SESSION['players'][$this->playerName];
        // Référence vers les données du joueur pour modification
        // Opérateur & : passage par référence (modifications directes)
        // Évite de répéter $_SESSION['players'][$this->playerName]
        $player['totalGames']++;              // Incrémentation du nombre total de parties
        $player['totalScore'] += $this->score; // Addition du score à la somme totale
        $player['totalMoves'] += $this->moves; // Addition des mouvements au total
        // Opérateurs d'assignation combinés : ++ (incrémentation), += (addition-assignation)
        
        if ($this->score > $player['bestScore']) {
            // Condition : vérifie si nouveau record de score
            // Opérateur > : comparaison supérieur strict
            $player['bestScore'] = $this->score; // Mise à jour du meilleur score
        }
        
        if ($timeTaken < $player['bestTime']) {
            // Condition : vérifie si nouveau record de temps
            // Opérateur < : comparaison inférieur strict (temps plus rapide)
            $player['bestTime'] = $timeTaken; // Mise à jour du meilleur temps
        }
        
        // Note : modification par référence, pas besoin de réassigner à $_SESSION
    }
    
    /**
     * Retourne l'état du jeu en HTML
     */
    // Documentation de la méthode de génération d'interface
    
    public function toHTML() {
        // Méthode publique : génère l'interface complète du jeu en HTML
        // Combine le plateau de jeu et les statistiques
        // Retourne une chaîne HTML complète
        
        $html = "<div class='game-board' data-pairs='{$this->difficulty}'>";
        // Initialisation avec conteneur principal du plateau
        // Classe CSS 'game-board' pour le styling
        // Attribut data-pairs : stocke le niveau de difficulté pour CSS/JS éventuel
        // Interpolation de variable {$this->difficulty} dans la chaîne
        
        foreach ($this->cards as $card) {
            // Boucle foreach : génère le HTML de chaque carte
            // $card : objet Card courant dans l'itération
            
            $html .= $card->toHTML($this->gameId);
            // Concaténation avec opérateur .= (ajout à la chaîne existante)
            // Appel de méthode toHTML() sur chaque carte
            // Passage de l'ID du jeu pour les liens d'action
        }
        
        $html .= "</div>"; // Fermeture du conteneur du plateau
        
        $html .= "<div class='game-stats'>"; // Ouverture du conteneur des statistiques
        $html .= "<p><strong>Joueur:</strong> {$this->playerName}</p>";
        // Ajout d'information sur le joueur avec interpolation
        $html .= "<p><strong>Mouvements:</strong> {$this->moves}</p>";
        // Affichage du nombre de mouvements avec interpolation
        $html .= "<p><strong>Paires trouvées:</strong> {$this->matches}/{$this->difficulty}</p>";
        // Affichage du progrès : paires trouvées / total
        // Format "X/Y" pour montrer l'avancement
        
        if ($this->isGameOver()) {
            // Condition : affichage spécial si jeu terminé
            // Section additionnelle avec résultats finaux
            
            $timeTaken = $this->gameEndTime - $this->gameStartTime;
            // Calcul du temps total de jeu
            
            $minutes = floor($timeTaken / 60); // Fonction floor() : partie entière de la division
            $seconds = $timeTaken % 60;        // Opérateur % : modulo (reste de la division)
            // Conversion secondes totales en minutes:secondes
            
            $html .= "<p class='game-over'><strong>🎉 Jeu terminé !</strong></p>";
            // Message de victoire avec emoji et classe CSS spéciale
            $html .= "<p><strong>Score:</strong> {$this->score}</p>";
            // Affichage du score final
            $html .= "<p><strong>Temps:</strong> {$minutes}m {$seconds}s</p>";
            // Affichage du temps formaté en minutes et secondes
            $html .= "<p><a href='index.php' class='btn'>Nouvelle partie</a></p>";
            // Lien pour commencer une nouvelle partie
            $html .= "<p><a href='leaderboard.php' class='btn'>Voir le classement</a></p>";
            // Lien vers le tableau des scores
        }
        
        $html .= "</div>"; // Fermeture du conteneur des statistiques
        
        return $html; // Retour de la chaîne HTML complète
    }
    
    // Getters
    // Commentaire de section regroupant toutes les méthodes d'accès en lecture
    // Pattern Getter : méthodes publiques pour accéder aux propriétés privées
    
    public function getCards() { return $this->cards; }
    // Getter pour le tableau des cartes - retourne l'array complet d'objets Card
    
    public function getMoves() { return $this->moves; }
    // Getter pour le nombre de mouvements - retourne un entier
    
    public function getMatches() { return $this->matches; }
    // Getter pour le nombre de paires trouvées - retourne un entier
    
    public function getPlayerName() { return $this->playerName; }
    // Getter pour le nom du joueur - retourne une chaîne de caractères
    
    public function getDifficulty() { return $this->difficulty; }
    // Getter pour le niveau de difficulté - retourne le nombre de paires
    
    public function getGameId() { return $this->gameId; }
    // Getter pour l'identifiant unique de la partie - retourne une chaîne
    
    public function getFlippedCards() { return $this->flippedCards; }
    // Getter pour les cartes actuellement retournées - retourne un array
    
    public function getScore() { return $this->score; }
    // Getter pour le score calculé - retourne un entier
    
    public function getGameTime() { 
        // Getter pour le temps de jeu avec calcul dynamique
        $endTime = $this->gameEndTime ?: time();
        // Opérateur ternaire raccourci ?: (Elvis operator)
        // Si $this->gameEndTime existe et n'est pas null : utilise cette valeur
        // Sinon : utilise time() (timestamp actuel)
        // Permet de calculer le temps même pendant une partie en cours
        
        return $endTime - $this->gameStartTime;
        // Retourne la durée en secondes : fin - début
        // Fonctionne que la partie soit terminée ou en cours
    }
}
// Fin de la classe Game
// Classe complète gérant toute la logique du jeu Memory
// Architecture orientée objet avec encapsulation et séparation des responsabilités
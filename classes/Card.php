<?php
// Ouverture de balise PHP pour définir une classe

/**
 * Classe Card - Représente une carte du jeu Memory
 * Version PHP pure sans JavaScript
 */
// Commentaire de documentation (DocBlock) décrivant la classe
// Utilise la syntaxe /** */ pour documentation standard

class Card {
    // Déclaration de classe avec mot-clé 'class'
    // Nom de classe 'Card' suivant la convention PascalCase
    
    private $id;        // Propriété privée : identifiant unique de la carte (entier)
    private $value;     // Propriété privée : valeur logique de la carte pour l'appariement (entier)
    private $isFlipped; // Propriété privée : état retourné de la carte (booléen)
    private $isMatched; // Propriété privée : état apparié de la carte (booléen)
    private $symbol;    // Propriété privée : symbole visuel de la carte (string avec emoji)
    
    // Modificateur 'private' : accès restreint à la classe elle-même (encapsulation)
    // Préfixe $ : obligatoire pour toutes les variables en PHP
    
    public function __construct($id, $value) {
        // Méthode constructeur : méthode magique appelée à l'instanciation
        // Modificateur 'public' : accessible depuis l'extérieur de la classe
        // __construct : nom spécial reconnu par PHP pour le constructeur
        // Paramètres : $id (identifiant) et $value (valeur) passés lors de new Card()
        
        $this->id = $id;             // Assignation de l'ID à la propriété de l'instance
        $this->value = $value;       // Assignation de la valeur à la propriété
        $this->isFlipped = false;    // Initialisation : carte non retournée au départ
        $this->isMatched = false;    // Initialisation : carte non appariée au départ
        $this->symbol = $this->generateSymbol($value); // Appel de méthode privée pour générer le symbole
        
        // $this : pseudo-variable référençant l'instance courante de l'objet
        // Opérateur -> : accès aux propriétés et méthodes d'un objet
    }
    
    /**
     * Retourne la carte
     */
    // Commentaire de documentation décrivant l'action de la méthode
    
    public function flip() {
        // Méthode publique pour retourner une carte
        // Nom de méthode descriptif suivant la convention camelCase
        // Aucun paramètre requis car agit sur l'instance courante
        
        if (!$this->isMatched) {
            // Condition de garde : empêche de retourner une carte déjà appariée
            // Opérateur ! : négation logique (NOT)
            // Logique : seules les cartes non appariées peuvent être retournées
            
            $this->isFlipped = !$this->isFlipped;
            // Inversion de l'état de retournement
            // !$this->isFlipped : négation de l'état actuel
            // Si false devient true, si true devient false (toggle)
        }
    }
    
    /**
     * Marque la carte comme trouvée
     */
    // Documentation de la méthode d'appariement
    
    public function setMatched() {
        // Méthode publique pour marquer une carte comme appariée
        // Convention de nommage : setXXX pour les setters
        
        $this->isMatched = true;  // Marque la carte comme appariée définitivement
        $this->isFlipped = true;  // Force l'affichage permanent (carte visible)
        // Logique : une carte appariée reste toujours visible
    }
    
    /**
     * Cache la carte
     */
    // Documentation de la méthode de masquage
    
    public function hide() {
        // Méthode publique pour cacher une carte
        // Utilisée quand les cartes ne correspondent pas
        
        if (!$this->isMatched) {
            // Condition de garde : ne cache que les cartes non appariées
            // Les cartes appariées restent visibles en permanence
            
            $this->isFlipped = false; // Remet la carte face cachée
        }
    }
    
    /**
     * Vérifie si deux cartes correspondent
     */
    // Documentation de la méthode de comparaison entre cartes
    
    public function matches(Card $otherCard) {
        // Méthode publique de comparaison avec type hinting
        // Paramètre Card $otherCard : type hinting obligeant un objet de type Card
        // Type hinting : vérification automatique du type par PHP
        
        return $this->value === $otherCard->getValue();
        // Comparaison des valeurs logiques des deux cartes
        // Opérateur === : comparaison stricte (type et valeur)
        // $this->value : valeur de la carte courante
        // $otherCard->getValue() : appel de méthode getter sur l'autre carte
        // Retourne true si les valeurs sont identiques, false sinon
    }
    
    // Getters
    // Commentaire de section pour regrouper les méthodes d'accès en lecture
    
    public function getId() {
        // Méthode getter pour l'identifiant
        // Convention : getXXX pour accéder aux propriétés privées
        return $this->id; // Retourne la valeur de la propriété privée $id
    }
    
    public function getValue() {
        // Méthode getter pour la valeur logique
        return $this->value; // Retourne la propriété privée $value
    }
    
    public function isFlipped() {
        // Méthode getter pour l'état retourné
        // Convention : isXXX pour les propriétés booléennes
        return $this->isFlipped; // Retourne l'état de retournement (true/false)
    }
    
    public function isMatched() {
        // Méthode getter pour l'état d'appariement
        return $this->isMatched; // Retourne l'état d'appariement (true/false)
    }
    
    public function getSymbol() {
        // Méthode getter pour le symbole visuel
        return $this->symbol; // Retourne le symbole emoji de la carte
    }
    
    /**
     * Génère un symbole selon la valeur
     */
    // Documentation de la méthode de génération de symboles
    
    private function generateSymbol($value) {
        // Méthode privée : accessible seulement depuis cette classe
        // Paramètre $value : valeur numérique pour laquelle générer un symbole
        // Appelée uniquement depuis le constructeur
        
        $symbols = [
            // Tableau associatif mappant valeurs numériques vers symboles emoji
            // Clé => Valeur : numéro de carte => emoji correspondant
            1 => '🌟', 2 => '🎯', 3 => '🚀', 4 => '🎨', 5 => '🎵', 6 => '🏆',
            7 => '🌈', 8 => '⚡', 9 => '🎪', 10 => '🎭', 11 => '🎲', 12 => '🎸',
            13 => '🎺', 14 => '🎻', 15 => '🎬', 16 => '📚', 17 => '🔬', 18 => '🎃',
            19 => '🌺', 20 => '🦋'
            // Tableau indexé de 1 à 20 avec des emojis variés et colorés
            // Chaque emoji est unique pour identifier visuellement les cartes
        ];
        
        return $symbols[$value] ?? '❓';
        // Retourne le symbole correspondant à la valeur
        // $symbols[$value] : accès à l'élément du tableau par sa clé
        // Opérateur null coalescing ?? : retourne '❓' si la clé n'existe pas
        // Gestion d'erreur : emoji question si valeur non trouvée
    }
    
    /**
     * Représentation HTML de la carte
     */
    // Documentation de la méthode de génération HTML
    
    public function toHTML($gameId) {
        // Méthode publique pour générer le HTML de la carte
        // Paramètre $gameId : identifiant du jeu pour les liens
        // Retourne une chaîne HTML complète pour afficher la carte
        
        $classes = ['card']; // Initialisation d'un tableau avec classe CSS de base
        // Toutes les cartes ont la classe 'card' pour le style commun
        
        if ($this->isFlipped) {
            // Condition pour ajouter une classe si la carte est retournée
            $classes[] = 'flipped'; // Ajout de classe CSS pour style de carte retournée
            // Syntaxe [] : ajoute un élément à la fin du tableau
        }
        
        if ($this->isMatched) {
            // Condition pour ajouter une classe si la carte est appariée
            $classes[] = 'matched'; // Classe CSS pour style de carte appariée (ex: bordure verte)
        }
        
        $classStr = implode(' ', $classes);
        // Fonction implode() : joint les éléments d'un tableau en chaîne
        // Premier paramètre ' ' : séparateur (espace) entre les éléments
        // Transforme ['card', 'flipped'] en 'card flipped'
        // Résultat : chaîne de classes CSS séparées par espaces
        
        $content = $this->isFlipped ? $this->symbol : '❓';
        // Opérateur ternaire pour déterminer le contenu affiché
        // Si carte retournée : affiche le symbole spécifique
        // Si carte cachée : affiche l'emoji point d'interrogation (dos de carte)
        
        // Lien pour retourner la carte (uniquement si pas déjà retournée ou appariée)
        // Commentaire expliquant la logique conditionnelle suivante
        
        if (!$this->isFlipped && !$this->isMatched) {
            // Condition composée avec opérateur AND logique &&
            // Première condition : !$this->isFlipped (carte non retournée)
            // Deuxième condition : !$this->isMatched (carte non appariée)
            // Logique : seules les cartes cachées et non appariées sont cliquables
            
            return "<a href='game.php?action=flip&card={$this->id}&game={$gameId}' class='$classStr'>$content</a>";
            // Génération d'un lien HTML cliquable
            // href : URL avec paramètres GET pour l'action de retournement
            // action=flip : indique l'action à effectuer
            // card={$this->id} : interpolation de l'ID de la carte
            // game={$gameId} : interpolation de l'ID du jeu
            // class='$classStr' : application des classes CSS
            // $content : contenu affiché (symbole ou ?)
            
        } else {
            // Bloc else : carte déjà retournée ou appariée
            return "<div class='$classStr'>$content</div>";
            // Génération d'un div statique (non cliquable)
            // Même classes et contenu mais sans lien
            // Les cartes retournées/appariées ne sont plus interactives
        }
    }
}
// Fin de la classe Card
// Toutes les méthodes et propriétés sont encapsulées dans cette classe
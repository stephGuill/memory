# Memory Game PHP 🧠

**Version PHP Pure** - Jeu de mémoire complet sans JavaScript ni base de données

## 🎯 Caractéristiques

- ✅ **PHP Pur** : Aucun JavaScript requis
- ✅ **Sans Base de Données** : Données stockées en session PHP
- ✅ **Responsive** : Compatible mobile, tablette, desktop
- ✅ **Classe Card.php** : Architecture orientée objet
- ✅ **Système de scoring** : Calcul intelligent des scores
- ✅ **Classements** : Top 10 meilleurs joueurs
- ✅ **Profils individuels** : Statistiques personnelles
- ✅ **Interface moderne** : Design CSS3 soigné

## 📁 Structure du Projet

```
memory-php/
├── classes/
│   ├── Card.php           # Classe pour les cartes
│   ├── Game.php           # Logique du jeu
│   └── ScoreManager.php   # Gestion des scores
├── css/
│   └── style.css          # Styles responsives
├── index.php              # Page d'accueil
├── game.php               # Interface de jeu
├── leaderboard.php        # Classements
├── profile.php            # Profils joueurs
├── test_installation.php  # Tests d'installation
└── README.md              # Documentation
```

## 🚀 Installation

### Prérequis
- **Serveur web** : Apache/Nginx
- **PHP** : 7.4 ou supérieur
- **Extensions** : session (standard)

### Étapes
1. Copier tous les fichiers dans votre répertoire web
2. Vérifier que PHP est configuré pour les sessions
3. Accéder à `test_installation.php` pour valider l'installation
4. Commencer à jouer sur `index.php`

## 🎮 Fonctionnalités

### 🎯 Jeu Principal
- **Configuration** : 3 à 12 paires de cartes
- **Gameplay** : Clic sur les cartes pour les retourner
- **Scoring** : Basé sur le temps et le nombre de mouvements
- **Sauvegarde** : Automatic en session PHP

### 🏆 Classements
- **Top 10 scores** : Meilleurs performances globales
- **Top 10 joueurs** : Classement par meilleur score personnel
- **Statistiques** : Nombre total de parties et joueurs

### 👤 Profils
- **Recherche** : Par nom de joueur
- **Statistiques** : Parties jouées, scores, temps
- **Historique** : 20 dernières parties
- **Moyennes** : Calculs automatiques

## 🔧 Architecture Technique

### Classes PHP
```php
Card.php
├── Propriétés : id, value, isFlipped, isMatched, symbol
├── Méthodes : flip(), setMatched(), matches(), toHTML()
└── Gestion : Affichage HTML avec liens

Game.php
├── Logique : Initialisation, mélange, vérification matches
├── Scoring : Calcul basé sur performance
├── Session : Sauvegarde automatique des scores
└── Interface : Génération HTML du plateau

ScoreManager.php
├── Stockage : Session PHP ($_SESSION)
├── Classements : Tri et pagination
├── Profils : Statistiques et historique
└── HTML : Génération des tableaux
```

### Flux de Données
```
1. Nouvelle partie → Game::__construct()
2. Action joueur → GET /game.php?action=flip&card=X
3. Traitement → Game::playCard()
4. Sauvegarde → Session PHP
5. Affichage → HTML généré côté serveur
6. Redirection → Header Location (si nécessaire)
```

## 🎨 Interface

### Design
- **CSS Grid** : Plateaux de jeu adaptatifs
- **Gradients** : Effets visuels modernes
- **Responsive** : Breakpoints mobile/tablette
- **Animations** : Transitions CSS pures

### Navigation
- **Liens simples** : Navigation par URL
- **Messages** : Feedback utilisateur contextuel
- **Redirections** : Gestion des états de jeu

## 💾 Gestion des Données

### Session PHP
```php
$_SESSION['current_game']    // Partie en cours (sérialisée)
$_SESSION['scores']          // Tableau des scores
$_SESSION['players']         // Statistiques des joueurs
```

### Avantages
- ✅ **Simplicité** : Pas de base de données
- ✅ **Performance** : Stockage en mémoire
- ✅ **Sécurité** : Données côté serveur uniquement

### Limites
- ⚠️ **Temporaire** : Données perdues à la fermeture session
- ⚠️ **Mono-utilisateur** : Une session = un utilisateur
- ⚠️ **Capacité** : Limitée par la configuration PHP

## 🔒 Sécurité

### Mesures Implémentées
- **Validation** : Toutes les entrées sont vérifiées
- **Échappement** : htmlspecialchars() systématique
- **Sessions** : Données stockées côté serveur
- **Paramètres** : Validation des types et limites

### Code Sécurisé
```php
// Validation stricte
$playerName = trim($_POST['playerName']);
if (empty($playerName) || strlen($playerName) > 20) {
    $error = "Nom invalide";
}

// Échappement HTML
echo htmlspecialchars($playerName);

// Vérification des paramètres
$cardId = intval($_GET['card']);
if ($cardId < 0 || $cardId >= count($cards)) {
    return false;
}
```

## 🧪 Tests

### Script de Test
`test_installation.php` vérifie :
- ✅ Version PHP (7.4+)
- ✅ Extensions requises
- ✅ Présence des classes
- ✅ Fonctionnement des sessions
- ✅ Simulation de jeu

### Tests Manuels
1. **Créer une partie** : Tester différentes difficultés
2. **Jouer** : Vérifier la logique de jeu
3. **Scores** : Contrôler la sauvegarde
4. **Navigation** : Tester tous les liens

## 📱 Responsive Design

### Breakpoints
```css
Desktop  (>768px) : Grille optimale, grandes cartes
Tablet   (≤768px) : Grille adaptée, cartes moyennes  
Mobile   (≤480px) : Grille compacte, petites cartes
```

### Adaptations
- **Cartes** : Tailles variables selon l'écran
- **Navigation** : Menu responsive
- **Tableaux** : Défilement horizontal si nécessaire
- **Textes** : Tailles adaptées

## 🔄 Workflow de Jeu

### Nouvelle Partie
1. `index.php` → Formulaire configuration
2. POST → Validation paramètres
3. Redirection → `game.php?new=1&player=X&difficulty=Y`
4. Création → `new Game()` + sauvegarde session

### Partie en Cours
1. Clic carte → `game.php?action=flip&card=X`
2. Traitement → `Game::playCard()`
3. Vérification → Match ou pas
4. Mise à jour → Session + HTML
5. Affichage → Page rafraîchie

### Fin de Partie
1. Détection → `Game::isGameOver()`
2. Calcul → Score final
3. Sauvegarde → Historique en session
4. Affichage → Félicitations + liens

## 🎯 Différences avec la Version JS

### Avantages Version PHP
- ✅ **Simplicité** : Pas de JavaScript complexe
- ✅ **Fiabilité** : Tout côté serveur
- ✅ **Compatibilité** : Fonctionne partout
- ✅ **Sécurité** : Logique protégée

### Limites Version PHP
- ⚠️ **Interactivité** : Pas d'animations fluides
- ⚠️ **Réactivité** : Rechargement de page
- ⚠️ **UX** : Moins d'effets visuels
- ⚠️ **Performance** : Plus de requêtes serveur

## 📈 Évolutions Possibles

### Court Terme
- **Persistance** : Sauvegarde en fichiers JSON
- **Themes** : Choix de couleurs/symboles
- **Difficultés** : Plus de niveaux

### Moyen Terme
- **Base de données** : MySQL/PostgreSQL
- **Multi-utilisateurs** : Comptes permanents
- **Statistiques** : Graphiques et analyses

### Long Terme
- **API** : Endpoints REST
- **Progressive Web App** : Fonctionnalités modernes
- **Temps réel** : WebSockets pour multijoueur

## 🏆 Conclusion

Cette version PHP pure du Memory Game démontre qu'il est possible de créer une application web complète et interactive sans JavaScript. Elle respecte parfaitement les exigences de base tout en offrant une expérience utilisateur satisfaisante.

**Idéal pour :**
- Apprentissage PHP orienté objet
- Environnements où JavaScript est désactivé
- Applications simples et fiables
- Démonstration de concepts back-end

---

**🎮 Amusez-vous bien avec cette version 100% PHP !**
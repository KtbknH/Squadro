# Projet Squadro - Implémentation PHP

## Informations générales

**Auteurs** : Amjad MACHALELE IBRAH et Glody KUTUMBAKANA KIENDI  
**Projet** : Implémentation du jeu Squadro en PHP  
**Type** : Jeu de stratégie abstrait pour 2 joueurs

## Vue d'ensemble du projet

Ce projet consiste en une implémentation complète du jeu Squadro en PHP, incluant la logique de jeu, l'interface utilisateur web et un système de tests unitaires. Le développement s'est fait en collaboration avec une IA (ChatGPT) pour la génération de code initial, suivi d'une analyse critique et d'améliorations manuelles.

## À propos de Squadro

Squadro est un jeu de stratégie abstrait créé par Adrián Jiménez Pascual et édité par Gigamic. Le but est d'être le premier à faire un aller-retour avec 4 de ses 5 pièces sur un plateau 6×6. Chaque pièce a une vitesse différente à l'aller et au retour, et peut capturer les pièces adverses en les renvoyant à leur point de départ.

### Règles principales
- **Objectif** : Faire un aller-retour avec 4 de ses 5 pièces
- **Mouvement** : Les pièces avancent selon leur vitesse (1, 2 ou 3 cases)
- **Capture** : Passer au-dessus d'une pièce adverse la renvoie à sa base
- **Retournement** : Arrivée au bout du plateau = demi-tour avec nouvelle vitesse

## Architecture du code

### Structure des classes principales

```
├── PieceSquadro.php         # Représentation d'une pièce
├── ArrayPieceSquadro.php    # Collection de pièces avec interfaces PHP
├── PlateauSquadro.php       # Plateau de jeu et logique spatiale
├── ActionSquadro.php        # Actions de jeu et règles métier
├── SquadroUIGenerator.php   # Générateur d'interface utilisateur
└── Tests/                   # Classes de tests unitaires
    ├── PieceSquadroTest.php
    ├── ArrayPieceSquadroTest.php
    ├── PlateauSquadroTest.php
    └── ActionSquadroTest.php
```

## Analyse et corrections du code initial

### Processus de développement

1. **Génération initiale** : Code de base produit par ChatGPT
2. **Analyse critique** : Identification des lacunes et problèmes
3. **Corrections ciblées** : Améliorations basées sur l'analyse
4. **Tests unitaires** : Validation du bon fonctionnement
5. **Interface utilisateur** : Développement de l'UI web

### Principales corrections apportées

#### Classe PieceSquadro
- ✅ **Constructeur privé** : Forcé l'utilisation des méthodes statiques
- ✅ **Méthode inverseDirection** : Conforme aux spécifications
- ✅ **Sérialisation JSON** : Méthodes toJson et fromJson fonctionnelles

#### Classe ArrayPieceSquadro
- ➕ **Interfaces PHP** : Implémentation de `ArrayAccess` et `Countable`
- ➕ **Méthodes requises** :
  - `offsetExists()` : Vérification d'existence d'une pièce
  - `offsetGet()` : Récupération de pièce par indice
  - `offsetSet()` : Ajout/modification de pièce
  - `offsetUnset()` : Suppression de pièce
  - `count()` : Nombre de pièces dans la collection

#### Classe PlateauSquadro
- 🔄 **Structure du plateau** : Changement vers un tableau d'`ArrayPieceSquadro`
- ➕ **Méthodes d'initialisation** :
  - `initCasesNeutres()` : Cases vides
  - `initCasesBlanches()` : Positionnement des pièces blanches
  - `initCasesNoires()` : Positionnement des pièces noires
- ➕ **Gestion des mouvements** :
  - `retireLigneJouable()` et `retireColonneJouable()` : Gestion des zones jouables
  - `getCoordDestination()` : Calcul des coordonnées de destination
  - `getDestination()` : Récupération de pièce à destination

#### Classe ActionSquadro
- 🔄 **Vérification de jouabilité** : `estJouablePiece()` avec toutes les conditions
- ➕ **Actions de jeu complètes** :
  - `jouePiece()` : Déplacement, retournement, gestion des captures
  - `reculePiece()` : Retour forcé à la position de départ/retournement
  - `sortPiece()` : Retrait des pièces ayant terminé le parcours
  - `remporteVictoire()` : Vérification de condition de victoire (4 pièces)

## Système de tests

### Méthodologie de test

Les tests unitaires sont organisés en 4 classes correspondant aux classes principales :

#### Interprétation des résultats
- **`testNomMéthode : OK`** ✅ : Méthode correcte, fonctionnement et rendu exacts
- **`testNomMéthode : KO`** ❌ : Méthode fonctionnelle mais rendu incorrect
- **Erreur** 🚫 : Méthode mal écrite, dysfonctionnement

#### Classes de test
```php
PieceSquadroTest.php      // Tests de la logique des pièces
ArrayPieceSquadroTest.php // Tests de la collection de pièces
PlateauSquadroTest.php    // Tests du plateau et positioning
ActionSquadroTest.php     // Tests des actions de jeu
```

### Approche collaborative

Les tests ont été développés :
- **Manuellement** : Conception des cas de test
- **Collaborativement** : Aide de collègues pour inspiration
- **Itérativement** : Amélioration basée sur les résultats

## Interface utilisateur

### Classe SquadroUIGenerator

Générateur d'interface web développé à partir d'une description visuelle et d'une image fournie à l'IA.

#### Méthodes principales
- **`debutHtmlAvecStyle()`** : Génération du HTML avec CSS pour le plateau de jeu
- **`debutHtml($titre)`** : Template HTML de base pour toute page
- **Méthodes statiques** : Génération modulaire des composants UI

#### Fonctionnalités
- **Plateau visuel** : Représentation graphique du jeu Squadro
- **Interactivité** : Gestion des clics et mouvements
- **Responsive** : Adaptation aux différentes tailles d'écran

## Gestion des interactions utilisateur

### Boutons et formulaires PHP

L'interface utilise des formulaires PHP pour gérer les interactions :

```php
// Exemple de traitement de bouton
if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'deplacer_piece':
            // Logique de déplacement
            break;
        case 'nouveau_jeu':
            // Réinitialisation
            break;
    }
}
```

### Cycle de développement

1. **Analyse** : Compréhension des besoins utilisateur
2. **Conception** : Design de l'interface
3. **Implémentation** : Codage avec aide IA
4. **Simplification** : Optimisation manuelle
5. **Test** : Validation fonctionnelle

## Documentation technique

### Standards de documentation

Le code utilise le format **PHPDoc** pour la documentation :

```php
/**
 * Description de la méthode
 * 
 * @param Type $parametre Description du paramètre
 * @return Type Description du retour
 * @throws Exception Description de l'exception
 */
public function methodeName($parametre): Type {}
```

### Avantages de PHPDoc
- **Auto-complétion** dans les IDE
- **Génération automatique** de documentation
- **Meilleure lisibilité** du code
- **Maintenance facilitée**

## Méthodologie de développement

### Approche hybride IA-Humain

1. **Génération IA** : Code initial rapide via ChatGPT
2. **Analyse humaine** : Évaluation critique et identification des problèmes
3. **Correction ciblée** : Améliorations précises et contextuelles
4. **Validation** : Tests exhaustifs manuels et automatisés

### Avantages de cette approche
- **Rapidité** : Prototype fonctionnel rapide
- **Qualité** : Corrections humaines expertes
- **Apprentissage** : Compréhension approfondie du code
- **Fiabilité** : Validation par tests unitaires

## Installation et utilisation

### Prérequis
- PHP 7.4 ou supérieur
- Serveur web (Apache/Nginx)
- Navigateur web moderne

### Installation
```bash
# Cloner le projet
git clone [url-du-projet]

# Configurer le serveur web
# Pointer le document root vers le dossier du projet

# Accéder à l'application
# http://localhost/squadro
```

### Utilisation
1. Ouvrir l'interface web
2. Cliquer sur "Nouvelle partie"
3. Jouer en cliquant sur les pièces pour les déplacer
4. Objectif : 4 pièces en aller-retour pour gagner

## Perspectives d'amélioration

### Fonctionnalités futures
- **IA opponent** : Intelligence artificielle comme adversaire
- **Sauvegarde** : Persistance des parties en cours
- **Multijoueur** : Jeu en ligne entre utilisateurs
- **Animations** : Transitions visuelles des mouvements
- **Statistiques** : Historique des parties et performances

### Optimisations techniques
- **Cache** : Mise en cache des calculs complexes
- **API REST** : Séparation frontend/backend
- **Base de données** : Stockage persistant des données
- **Tests automatisés** : Intégration continue

## Conclusion

Ce projet illustre parfaitement l'efficacité d'une approche collaborative entre intelligence artificielle et expertise humaine. L'IA a permis un démarrage rapide avec un code fonctionnel de base, tandis que l'analyse critique humaine a identifié et corrigé les lacunes pour aboutir à une implémentation robuste et complète du jeu Squadro.

La combinaison de la génération automatique, de la révision manuelle, des tests rigoureux et d'une interface utilisateur soignée démontre une méthodologie de développement moderne et efficace, adaptée aux projets de complexité moyenne.

## Ressources

- **Règles officielles** : [Gigamic Squadro](https://www.gigamic.com/jeu/squadro-classic)
- **Jeu en ligne** : [Board Game Arena - Squadro](https://fr.boardgamearena.com/gamepanel?game=squadro)
- **Documentation PHP** : [PHPDoc](https://docs.phpdoc.org/)
- **Tests unitaires PHP** : [PHPUnit](https://phpunit.de/)

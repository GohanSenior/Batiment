# 🏢 Projet Bâtiment - Synthèse POO en PHP

## 📋 Description du projet

Ce projet est une synthèse pratique des concepts de **Programmation Orientée Objet (POO)** en PHP, réalisé dans le cadre de ma formation AFPA. Il modélise un système de gestion de bâtiments, de pièces et de meubles, illustrant les principes fondamentaux de la POO.

## 🎯 Objectifs pédagogiques

- ✅ Maîtriser les concepts de **classes** et d'**objets**
- ✅ Comprendre et appliquer l'**héritage**
- ✅ Utiliser les **classes abstraites**
- ✅ Implémenter la **gestion d'exceptions personnalisées**
- ✅ Appliquer l'**encapsulation** avec les modificateurs de visibilité
- ✅ Utiliser l'**autoloading** de classes

## 🏗️ Architecture du projet

### Structure des fichiers

```markdown
Batiment/
│
├── index.php                          # Point d'entrée et démonstration
├── classes/
│   ├── Contenant.class.php           # Classe abstraite parente
│   ├── Batiment.class.php            # Classe pour gérer les bâtiments
│   ├── Piece.class.php               # Classe pour gérer les pièces
│   ├── Meuble.class.php              # Classe pour gérer les meubles
│   ├── BatimentException.class.php   # Exception personnalisée
│   └── PieceException.class.php      # Exception personnalisée
```

### Hiérarchie des classes

```markdown
Contenant (classe abstraite)
├── Meuble
└── Piece

Batiment (classe indépendante)

Exception
├── BatimentException
└── PieceException
```

## 🔧 Concepts POO implémentés

### 1. **Héritage**

- `Meuble` et `Piece` héritent de la classe abstraite `Contenant`
- Partage des propriétés communes : largeur, hauteur, profondeur, nom

### 2. **Classe abstraite**

- `Contenant` : classe abstraite définissant la structure de base
- Ne peut pas être instanciée directement

### 3. **Encapsulation**

- Propriétés `private` et `protected`
- Méthodes d'accès (getters) pour contrôler l'accès aux données

### 4. **Polymorphisme**

- Redéfinition de `__toString()` dans les classes filles
- Utilisation de `static::class` pour le polymorphisme

### 5. **Gestion d'exceptions**

- Exceptions personnalisées : `BatimentException` et `PieceException`
- Gestion des erreurs métier (capacité maximale dépassée)

### 6. **Autoloading**

- Chargement automatique des classes avec `spl_autoload_register()`

## 📊 Fonctionnalités

### Classe Batiment

- 🏠 Gestion d'une adresse
- 📏 Limitation du nombre de pièces maximum
- ➕ Ajout/suppression de pièces
- 📊 Calcul du nombre de pièces libres

### Classe Piece

- 📐 Hérite des dimensions de `Contenant`
- 🪑 Gestion des meubles contenus
- 📏 Limitation du nombre de meubles maximum
- ➕ Ajout/suppression de meubles
- 📊 Calculs de volume et surface

### Classe Meuble

- 📐 Hérite des dimensions de `Contenant`
- 📊 Calcul du volume et de la surface au sol
- 🏷️ Nom personnalisable (par défaut : "generique")

## 🚀 Utilisation

### Prérequis

- PHP 8.0 ou supérieur
- Serveur web local (XAMPP, WAMP, MAMP) ou PHP CLI

### Exécution

```bash
# En ligne de commande
php index.php

# Ou via un navigateur
http://localhost/votre-chemin/Batiment/index.php
```

### Exemple d'utilisation

```php
// Création de meubles
$meuble1 = new Meuble(5, 3, 7);
$meuble2 = new Meuble(2, 2, 4, "Table basse");

// Création d'une pièce
$salon = new Piece(20, 10, 15, "Salon", 5);
$salon->ajouterMeuble($meuble1);

// Création d'un bâtiment
$batiment = new Batiment("123 Rue Principale", 4, 0);
$batiment->ajouterPiece($salon);

// Affichage
echo $batiment;
```

## 🛡️ Gestion d'erreurs

Le projet inclut une gestion robuste des erreurs :

- **BatimentException** : levée quand on essaie d'ajouter trop de pièces
- **PieceException** : levée quand on essaie d'ajouter trop de meubles
- **Bloc try-catch** : capture et affiche les erreurs de manière appropriée

## 🧪 Cas de test inclus

Le fichier [index.php](index.php) contient plusieurs scénarios de test :

- Création de meubles avec et sans nom
- Ajout de meubles dans des pièces
- Gestion de multiple bâtiments
- Tests des limites et exceptions

## 📚 Compétences développées

- **Conception orientée objet** : modélisation d'un domaine métier
- **Héritage et abstraction** : factorisation du code
- **Gestion d'exceptions** : robustesse de l'application  
- **Bonnes pratiques PHP** : autoloading, typage, documentation
- **Architecture logicielle** : séparation des responsabilités

## 👨‍💻 Auteur

Projet réalisé dans le cadre de la formation **Développeur Web et Web Mobile** à l'**AFPA**.

---

*Ce projet démontre une maîtrise des concepts fondamentaux de la POO en PHP et constitue une base solide pour des applications plus complexes.*

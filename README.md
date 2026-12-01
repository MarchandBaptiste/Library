# Audit et évolution d'une application PHP

Compte rendu de la reprise du projet : audit de l'existant, correction des problèmes structurels et sécurisation, sans régression fonctionnelle.

## 1. Constats initiaux

- **Aucune séparation des responsabilités** : HTML, connexion à la base, SQL et logique métier mélangés dans les mêmes fichiers.
- **Code dupliqué** : header, footer et connexion à la base répétés dans plusieurs fichiers.
- **Arborescence** : base de données, scripts de traitement et vues au même niveau, avec un fichier `.sqlite` parasite à la racine.
- **Chemins relatifs fragiles** : inclusions et accès à la base cassés au moindre déplacement de fichier.
- **Aucune gestion d'erreurs** : pas de vérification d'existence ni de `404` sur les identifiants invalides.

## Évolution de l'arborescence

### Avant (Arborescence de base)

```text
│   source-etudiantdatabase.sqlite
│
└───source-etudiant
    │   author.php
    │   book.php
    │   database.sqlite
    │   delete-book.php
    │   index.php
    │   library.sql
    │
    └───assets
        ├───css
        │       style.css
        │       style.css.map
        │       style.scss
        │
        └───img
                open-book.svg
```

### V2

```text
│   .gitignore
│   README.md
│
└───source-etudiant
    │   author.php
    │   book.php
    │   index.php
    │
    ├───assets
    │   ├───img
    │   │       open-book.svg
    │   │
    │   ├───js
    │   │       script.js
    │   │
    │   └───style
    │       ├───css
    │       │       style.css
    │       │       style.css.map
    │       │
    │       └───scss
    │           │   main.scss
    │           │
    │           ├───abstracts
    │           │       _index.scss
    │           │       _variables.scss
    │           │
    │           ├───bases
    │           │       _index.scss
    │           │       _reset.scss
    │           │
    │           └───layouts
    │                   _card.scss
    │                   _general.scss
    │                   _header.scss
    │                   _index.scss
    │                   _main.scss
    │
    ├───config
    │       constants.php
    │
    ├───database
    │   │   database.sqlite
    │   │   library.sql
    │   │
    │   └───queries
    │           queries.php
    │
    ├───Helpers
    │       db_connect.php
    │
    ├───partials
    │       footer.php
    │       header.php
    │
    └───Utils
            delete-book.php
```

## V2 - Améliorations

- **Configuration** : constante `DOCUMENT_ROOT` dans `config/constants.php` pour des chemins absolus fiables.
- **Assets** : réorganisés en `css/`, `scss/` (découpé en partiels `abstracts/`, `bases/`, `layouts/`) et `js/`.
- **Base de données** : fichiers regroupés dans `database/`, connexion centralisée dans `Helpers/db_connect.php`.
- **Vues** : header et footer factorisés en partials, titres de page dynamiques.
- **Fiabilité** : erreurs `404` ajoutées, existence du livre vérifiée avant suppression.

### V3

```text
│   .gitignore
│   LA MANU_TP_POO Avancée.pdf
│   README.md
│
└───source-etudiant
    │   index.php
    │
    ├───assets
    │   ├───img
    │   │       open-book.svg
    │   │
    │   ├───js
    │   │       script.js
    │   │
    │   └───style
    │       ├───css
    │       │       style.css
    │       │       style.css.map
    │       │
    │       └───scss
    │           │   main.scss
    │           │
    │           ├───abstracts
    │           │       _index.scss
    │           │       _variables.scss
    │           │
    │           ├───bases
    │           │       _index.scss
    │           │       _reset.scss
    │           │
    │           └───layouts
    │                   _card.scss
    │                   _general.scss
    │                   _header.scss
    │                   _index.scss
    │                   _main.scss
    │
    ├───config
    │       constants.php
    │
    ├───Controllers
    │       authors.php
    │       books.php
    │
    ├───database
    │       database.sqlite
    │       library.sql
    │
    ├───Helpers
    │       db_connect.php
    │
    ├───Models
    │       author.php
    │       book.php
    │
    ├───templates
    │   ├───authors
    │   │       author.php
    │   │
    │   ├───books
    │   │       book.php
    │   │       home.php
    │   │
    │   └───partials
    │           footer.php
    │           header.php
    │
    └───Utils
```

## V3 - Améliorations

- **Architecture MVC** : le SQL uniquement dans `Models/`, le traitement des requêtes dans `Controllers/`, le HTML uniquement dans `templates/`.

### V4

```text
│   .gitignore
│   index.php
│   LA MANU_TP_POO Avancée.pdf
│   README.md
│
├───assets
│   ├───img
│   │       open-book.svg
│   │
│   ├───js
│   │       script.js
│   │
│   └───style
│       ├───css
│       │       style.css
│       │       style.css.map
│       │
│       └───scss
│           │   main.scss
│           │
│           ├───abstracts
│           │       _index.scss
│           │       _variables.scss
│           │
│           ├───bases
│           │       _index.scss
│           │       _reset.scss
│           │
│           └───layouts
│                   _card.scss
│                   _general.scss
│                   _header.scss
│                   _index.scss
│                   _main.scss
│
├───config
│       constants.php
│
├───Controllers
│       authors.php
│       books.php
│
├───database
│       database.sqlite
│       library.sql
│
├───Helpers
│       db_connect.php
│
├───Models
│       author.php
│       book.php
│
├───templates
│   │   default.php
│   │
│   ├───authors
│   │       author.php
│   │
│   └───books
│           book.php
│           home.php
│
└───Utils
        viewsUtils.php
```

## V4 - Améliorations

- **Buffer** : `Utils/viewsUtils.php` charge les vues, `templates/default.php` contient header, footer et zone dynamique. Les contrôleurs passent leurs variables via `compact()` dans `renderViews()`.

## V5

Arborescence identique à la V4.

## V5 - Améliorations

- **Modèles orientés objet** : classes `Book` et `Author`, les anciennes fonctions deviennent des méthodes publiques.
- **Propriétés typées** nullables avec `private(set)`, `declare(strict_types=1)` et types de retour explicites.
- **Hydratation PDO** : `FETCH_CLASS` renvoie des objets au lieu de tableaux associatifs, les templates utilisent `$book->title` au lieu de `$book['title']`.

## V6 - Professionnaliser l'organisation du projet

Le projet grossit. Le chargement des fichiers devient fastidieux à maintenir et l'arrivée d'un nouveau développeur sur le dépôt nécessiterait trop d'explications implicites sur l'organisation du code.

### Mission :

- Relever les freins actuels à la scalabilité et à la standardisation du dépôt (Migration l'ensemble du code en orienté objet).
- Proposer et mettre en place les oUtils et conventions standards de l'écosystème PHP pour automatiser le chargement du code et homogénéiser sa structure.
- Gérer les dépendance du projet avec composer
- `index.php` : front controller : lit l'URI, en extrait le contrôleur (premier segment) et la méthode (second segment) et instancie dynamiquement la classe correspondante chargée automatiquement par l'autoloader PSR-4 de Composer

```text
│   .gitignore
│   composer.json
│   index.php
│   LA MANU_TP_POO Avancée.pdf
│   README.md
│   
├───assets
│   ├───img
│   │       open-book.svg
│   │       
│   ├───js
│   │       script.js
│   │       
│   └───style
│       ├───css
│       │       style.css
│       │       style.css.map
│       │       
│       └───scss
│           │   main.scss
│           │   
│           ├───abstracts
│           │       _index.scss
│           │       _variables.scss
│           │       
│           ├───bases
│           │       _index.scss
│           │       _reset.scss
│           │       
│           └───layouts
│                   _card.scss
│                   _general.scss
│                   _header.scss
│                   _index.scss
│                   _main.scss
│                   
├───config
│       constants.php
│       
├───database
│       database.sqlite
│       library.sql
│       
├───src
│   ├───Controllers
│   │       AuthorsController.php
│   │       BooksController.php
│   │       
│   ├───Helpers
│   │       Database.php
│   │       
│   ├───Models
│   │       Author.php
│   │       Book.php
│   │       
│   └───Utils
│           viewsUtils.php
│           
├───templates
│   │   default.php
│   │   
│   ├───authors
│   │       index.php
│   │       
│   └───books
│           index.php
│           show.php
│           
└───vendor
    │   autoload.php
    │   
    └───composer
            autoload_classmap.php
            autoload_namespaces.php
            autoload_psr4.php
            autoload_real.php
            autoload_static.php
            ClassLoader.php
            LICENSE
            
```
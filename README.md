# 📰 MIABD News

Application d'actualités **Sénégal & Monde** — Projet d'Ingénierie Logicielle (Master MIABD).

Développée de façon **incrémentale**, version après version, jusqu'à atteindre une architecture **MVC** complète.

| | |
|---|---|
| **Version actuelle** | `v2` — architecture **MVC** |
| **Stack** | HTML · CSS · JavaScript · PHP (POO / PDO) · MySQL (MariaDB) |
| **Serveur** | XAMPP (Apache + MySQL) |

---

## ✨ Fonctionnalités

- **Accueil** : tous les articles de toutes les catégories, avec un article « À la une ».
- **Onglets dynamiques** : les catégories sont chargées depuis la base ; cliquer sur *Sport*, *Santé*, etc. filtre les articles.
- **Page article** : détail complet d'une actualité + articles similaires.
- **Administration (CRUD)** :
  - Ajouter / modifier / supprimer un **article**
  - Ajouter / modifier / supprimer une **catégorie**
- **Design premium** : style magazine, fond blanc, responsive, couleurs de catégorie dynamiques.
- **URLs propres** : `/article/5`, `/categorie/2`, `/admin`… (routeur + `.htaccess`).

---

## 🏛️ Architecture MVC (v2)

L'application repose sur un **contrôleur frontal unique** (`index.php`) qui distribue
chaque requête au bon contrôleur via un **routeur**.

```
Requête ─▶ .htaccess ─▶ index.php ─▶ Router ─▶ Controller ─▶ Model ─▶ Base
                                                    │
                                                    ▼
                                                  View (HTML)
```

- **Model** (`app/models/`) : accès aux données (SQL), aucune logique d'affichage.
- **View** (`app/views/`) : uniquement de l'affichage (HTML + PHP minimal).
- **Controller** (`app/controllers/`) : reçoit la requête, appelle les modèles, choisit la vue.

---

## 🚀 Installation

### 1. Placer le projet
Le dossier `miabd_news/` doit se trouver dans le répertoire **`htdocs`** de XAMPP :
```
C:\xampp\htdocs\miabd_news
```

### 2. Démarrer XAMPP
Ouvrez le **panneau de contrôle XAMPP** et démarrez **Apache** et **MySQL**.

> ⚙️ Le routage utilise `mod_rewrite` (activé par défaut dans XAMPP).

### 3. Importer la base de données
**Option A — phpMyAdmin**
1. Ouvrez http://localhost/phpmyadmin
2. Onglet *Importer* → choisissez `database/mglsi_news.sql` → *Exécuter*.

**Option B — ligne de commande** (préserve les accents)
```bash
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 -e "source C:/xampp/htdocs/miabd_news/database/mglsi_news.sql"
```

### 4. Lancer l'application
Ouvrez : **http://localhost/miabd_news**

> ℹ️ Les identifiants de connexion sont dans [`app/config/config.php`](app/config/config.php).
> Par défaut : utilisateur `root`, sans mot de passe (configuration standard XAMPP).

---

## 📁 Structure du projet

```
miabd_news/
├── index.php                     # Contrôleur frontal (point d'entrée unique)
├── .htaccess                     # Réécriture d'URL vers index.php
├── app/
│   ├── bootstrap.php             # Amorçage : constantes, autoloader, session
│   ├── routes.php                # Déclaration des routes
│   ├── config/
│   │   └── config.php            # Identifiants base de données
│   ├── core/                     # Cœur du framework maison
│   │   ├── Database.php          # Connexion PDO (singleton)
│   │   ├── Model.php             # Classe mère des modèles
│   │   ├── Controller.php        # Classe mère des contrôleurs (rendu des vues)
│   │   └── Router.php            # Routeur (URL → contrôleur/action)
│   ├── models/                   # MODEL — accès aux données
│   │   ├── Article.php
│   │   └── Categorie.php
│   ├── controllers/              # CONTROLLER — logique applicative
│   │   ├── HomeController.php
│   │   ├── ArticleController.php
│   │   └── AdminController.php
│   ├── views/                    # VIEW — affichage
│   │   ├── layouts/{header,footer}.php
│   │   ├── home/index.php
│   │   ├── article/{show,not-found}.php
│   │   └── admin/{dashboard,article-form}.php
│   └── helpers/
│       └── view.php              # Fonctions utilitaires (url, e, formatDate…)
├── assets/
│   ├── css/style.css             # Design system
│   └── js/main.js                # Interactions (menu, flash…)
├── database/
│   └── mglsi_news.sql            # Schéma + données réelles
└── README.md
```

---

## 🧭 Routes principales

| Méthode | URL | Contrôleur |
|---------|-----|-----------|
| GET  | `/` | `HomeController@index` |
| GET  | `/categorie/{id}` | `HomeController@categorie` |
| GET  | `/article/{id}` | `ArticleController@show` |
| GET  | `/admin` | `AdminController@index` |
| GET  | `/admin/article/nouveau` | `AdminController@articleForm` |
| GET  | `/admin/article/{id}/modifier` | `AdminController@articleForm` |
| POST | `/admin/article/enregistrer` | `AdminController@articleSave` |
| POST | `/admin/article/{id}/supprimer` | `AdminController@articleDelete` |
| POST | `/admin/categorie/enregistrer` | `AdminController@categorieSave` |
| POST | `/admin/categorie/{id}/supprimer` | `AdminController@categorieDelete` |

---

## 🌿 Gestion des versions (Git)

Modèle **une branche par version** :

| Branche | Contenu |
|---------|---------|
| `v1` | Application fonctionnelle (PHP procédural structuré) |
| `v2` | **Refactorisation MVC** (front controller, routeur, models/views/controllers) — **version actuelle** |
| `v3…` | *(à venir)* évolutions futures |

```bash
git branch                 # voir les branches
git checkout v2            # se placer sur la v2
```

### Publier sur GitHub
```bash
gh auth login                                   # 1re fois : se connecter
gh repo create miabd_news --public --source=. --push
# ou avec un dépôt déjà créé :
git remote add origin https://github.com/<utilisateur>/miabd_news.git
git push -u origin v1
git push -u origin v2
```

---

*Projet réalisé dans le cadre du Master MIABD — module Ingénierie Logicielle.*

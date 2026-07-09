# 📰 MGLSI News

Application d'actualités **Sénégal & Monde** — Projet d'Ingénierie Logicielle (Master MGLSI).

Développée de façon **incrémentale**, version après version, jusqu'à atteindre une architecture **MVC** complète.

| | |
|---|---|
| **Version actuelle** | `v1` |
| **Stack** | HTML · CSS · JavaScript · PHP · MySQL (MariaDB) |
| **Serveur** | XAMPP (Apache + MySQL) |

---

## ✨ Fonctionnalités de la v1

- **Accueil** : tous les articles de toutes les catégories, avec un article « À la une ».
- **Onglets dynamiques** : les catégories sont chargées depuis la base ; cliquer sur *Sport*, *Santé*, etc. filtre les articles.
- **Page article** : détail complet d'une actualité + articles similaires.
- **Administration (CRUD)** :
  - Ajouter / modifier / supprimer un **article**
  - Ajouter / modifier / supprimer une **catégorie**
- **Design premium** : style magazine, responsive, couleurs de catégorie dynamiques.

---

## 🚀 Installation

### 1. Placer le projet
Le dossier `mglsi_news/` doit se trouver dans le répertoire **`htdocs`** de XAMPP :
```
C:\xampp\htdocs\mglsi_news
```

### 2. Démarrer XAMPP
Ouvrez le **panneau de contrôle XAMPP** et démarrez **Apache** et **MySQL**.

### 3. Importer la base de données
**Option A — phpMyAdmin**
1. Ouvrez http://localhost/phpmyadmin
2. Onglet *Importer* → choisissez `database/mglsi_news.sql` → *Exécuter*.

**Option B — ligne de commande**
```bash
C:\xampp\mysql\bin\mysql.exe -u root < database/mglsi_news.sql
```

### 4. Lancer l'application
Ouvrez : **http://localhost/mglsi_news**

> ℹ️ Les identifiants de connexion sont dans [`config/database.php`](config/database.php).
> Par défaut : utilisateur `root`, sans mot de passe (configuration standard XAMPP).

---

## 📁 Structure du projet

```
mglsi_news/
├── config/
│   └── database.php          # Connexion PDO
├── includes/
│   ├── functions.php         # Accès aux données + helpers
│   ├── header.php            # En-tête + navigation dynamique
│   └── footer.php            # Pied de page
├── assets/
│   ├── css/style.css         # Design system
│   └── js/main.js            # Interactions (menu, flash…)
├── admin/                    # Espace de gestion (CRUD)
│   ├── index.php             # Tableau de bord
│   ├── article-form.php      # Formulaire article
│   ├── article-save.php      # Traitement article
│   ├── article-delete.php
│   ├── categorie-save.php
│   └── categorie-delete.php
├── database/
│   └── mglsi_news.sql        # Schéma + données réelles
├── index.php                 # Accueil + filtre par catégorie
├── article.php               # Détail d'un article
└── README.md
```

---

## 🌿 Gestion des versions (Git)

Le développement suit un modèle **une branche par version** :

| Branche | Contenu |
|---------|---------|
| `v1` | Application fonctionnelle (PHP procédural structuré) — **version actuelle** |
| `v2` | *(à venir)* refactorisation partielle |
| `v3…` | *(à venir)* architecture **MVC** complète |

```bash
# Voir les branches
git branch

# Démarrer la v2 à partir de la v1
git checkout -b v2
```

### Publier sur GitHub
```bash
gh auth login                                   # 1re fois : se connecter
gh repo create mglsi_news --public --source=. --push
# ou avec un dépôt déjà créé :
git remote add origin https://github.com/<utilisateur>/mglsi_news.git
git push -u origin v1
```

---

## 🗺️ Feuille de route vers le MVC

- **v1** ✅ — Pages PHP structurées (config / includes / admin), CRUD complet, design premium.
- **v2** — Séparation Modèle / Vue : classes `Article`, `Categorie`, dossier `views/`.
- **v3** — Contrôleurs + routeur (front controller), architecture **MVC** complète.

---

*Projet réalisé dans le cadre du Master MGLSI — module Ingénierie Logicielle.*

# 🎓 Concours PIGIER CI — Gestion des résultats

Application web **PHP / MySQL** de gestion d'un concours d'entrée : inscription des candidats, saisie des notes, calcul automatique des moyennes, classement et consultation des résultats par les candidats.

![Tableau de bord](docs/tableau-de-bord.jpg)

## Fonctionnalités

**Espace administrateur**
- Tableau de bord : inscrits, notes saisies, admis / refusés, taux de réussite, répartition par filière
- Gestion des candidats : ajout, modification, suppression, recherche et filtre par filière
- Saisie des notes avec **aperçu en direct** de la moyenne, correction des notes existantes
- Classement général avec filtres, **export CSV** (compatible Excel) et impression

**Espace candidat**
- Connexion par **matricule + date de naissance**
- Affichage de la décision (admis / refusé / en attente)
- Relevé de notes détaillé et imprimable pour les candidats refusés

![Classement](docs/resultats.jpg)

## Règles de calcul

| Matière | Calcul | Coefficient |
|---|---|---|
| Informatique | (écrit + oral) / 2 | 2 |
| Anglais | (écrit + oral) / 2 | 1 |
| **Moyenne générale** | (info × 2 + anglais × 1) / 3 | — |

Admission si moyenne générale ≥ 10/20. Les coefficients, le seuil et les filières se règlent dans [`config.php`](config.php).

## Sécurité

- Requêtes **préparées PDO** partout (pas d'injection SQL)
- Échappement systématique des sorties (protection XSS)
- Jetons **CSRF** sur tous les formulaires, déconnexion en POST
- Mot de passe admin **haché** (`password_hash` / `password_verify`), régénération de l'ID de session
- Pages admin et candidat protégées, validation serveur des données (notes 0–20, dates, matricules)
- Intégrité en base : clé étrangère avec suppression en cascade, contrainte `CHECK` sur les notes, une seule fiche de notes par candidat

## Stack

PHP 8 · MySQL 8 · PDO · Bootstrap 5.3 · JavaScript vanilla

## Installation (WampServer / XAMPP)

1. Copier le dossier dans `www/` (Wamp) ou `htdocs/` (XAMPP).
2. Importer [`database/concours_pigier.sql`](database/concours_pigier.sql) dans phpMyAdmin (crée la base `concours_pigier` avec des données fictives).
3. Adapter les accès MySQL dans [`config.php`](config.php) si besoin (par défaut `root` sans mot de passe).
4. Ouvrir `http://localhost/<dossier>/`.

Ou avec le serveur intégré de PHP :

```bash
php -S localhost:8000
```

### Comptes de démonstration

| Rôle | Identifiant | Mot de passe |
|---|---|---|
| Administrateur | `admin` | `admin` |
| Candidat admis | `2600101` | date de naissance `21/07/2004` |
| Candidat refusé | `2600107` | date de naissance `09/02/2005` |

> En production, changez le mot de passe admin : générez un hash avec
> `php -r "echo password_hash('nouveau_mdp', PASSWORD_DEFAULT);"` et placez-le dans `config.php`
> (ou dans la variable d'environnement `ADMIN_PASSWORD_HASH`).

## Structure

```
├── index.php            Connexion (candidat / admin)
├── admin.php            Tableau de bord
├── candidats.php        Liste, recherche, suppression
├── candidat_form.php    Ajout / modification d'un candidat
├── notes.php            Saisie et correction des notes
├── resultats.php        Classement, export CSV
├── resultat.php         Résultat du candidat
├── releve.php           Relevé de notes détaillé
├── logout.php
├── config.php           Configuration (BD, admin, règles du concours)
├── includes/            Session, connexion PDO, fonctions, gabarits
├── assets/css/          Bootstrap + styles
└── database/            Script SQL
```

## Auteur

**YAO Koffi Eliel** — projet réalisé dans le cadre de la formation à PIGIER Côte d'Ivoire.

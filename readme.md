# Médiathèque

Application web de gestion d'une médiathèque, développée en **PHP 8 orienté objet sans framework**, avec **MySQL** et **Tailwind CSS**.

Projet fil rouge du titre professionnel *Développeur Web et Web Mobile* (M2i).

Le public consulte le catalogue (livres, livres numériques, DVD, magazines). Le personnel connecté gère les documents, les membres, les emprunts, les retours et les retards.

## Sommaire

1. [Fonctionnalités](#fonctionnalités)
2. [Technologies](#technologies)
3. [Prérequis](#prérequis)
4. [Installation](#installation)
5. [Lancer l'application](#lancer-lapplication)
6. [Données de démonstration](#données-de-démonstration)
7. [Règles de gestion](#règles-de-gestion)
8. [Pages et routes](#pages-et-routes)
9. [Architecture](#architecture)
10. [Sécurité](#sécurité)
11. [Dépannage](#dépannage)
12. [Limites et évolutions prévues](#limites-et-évolutions-prévues)

## Fonctionnalités

**Public (sans connexion)**

- Page d'accueil et catalogue de tous les documents.
- Fiche d'un document : titre, créateur, référence, durée de prêt, disponibilité.

**Personnel (après connexion)**

- Résumé sur l'accueil : nombre de documents, de membres et d'emprunts en retard.
- Documents : création, modification et suppression (livre, livre numérique, DVD, magazine) avec validation des données, dont l'ISBN.
- Membres : création avec profil d'abonnement (Jeune, Standard, Plus), numéro de carte attribué automatiquement, fiche avec la liste des emprunts en cours, changement de profil.
- Emprunts : enregistrement depuis la fiche d'un document avec le numéro de carte du membre, liste des emprunts en cours, retour d'un document.
- Retards : page dédiée, triée par date de retour prévue, avec le nombre de jours de retard.

## Technologies

| Domaine | Choix |
| --- | --- |
| Langage | PHP 8.1 ou plus (enums, `match`, typage strict) |
| Base de données | MySQL 5.7+ ou MariaDB 10.2+, accès par PDO |
| Dépendances | Composer, `vlucas/phpdotenv` |
| Interface | Tailwind CSS 4 (script navigateur), gabarits PHP |
| Environnement de développement | MAMP, serveur intégré de PHP |

## Prérequis

- PHP 8.1 ou plus, avec l'extension `pdo_mysql`.
- MySQL ou MariaDB (avec MAMP, il est déjà fourni).
- [Composer](https://getcomposer.org/).
- Git.

Vérifier les versions :

```bash
php -v
composer --version
```

## Installation

### 1. Récupérer le projet

```bash
git clone https://github.com/finbux/mediatheque.git
cd mediatheque
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Créer la base de données

Dans phpMyAdmin (ou en ligne de commande), créer une base vide nommée `mediatheque`, avec l'interclassement `utf8mb4_unicode_ci`.

Importer ensuite les deux fichiers du dossier `database/`, dans cet ordre :

1. `schema.sql` : crée les tables `documents`, `membres`, `emprunts` et `utilisateurs`.
2. `jeu_de_donnees.sql` : ajoute des documents, des membres et des emprunts de démonstration.

> `schema.sql` supprime et recrée les tables `documents`, `membres` et `emprunts` : toutes leurs données sont perdues. La table `utilisateurs` (comptes du personnel) est conservée.

En ligne de commande :

```bash
mysql -u votre_utilisateur -p mediatheque < database/schema.sql
mysql -u votre_utilisateur -p mediatheque < database/jeu_de_donnees.sql
```

### 4. Configurer l'environnement

Copier le fichier d'exemple, puis renseigner les valeurs :

```bash
cp .env.example .env
```

| Variable | Rôle | Exemple |
| --- | --- | --- |
| `DB_HOST` | Serveur MySQL | `127.0.0.1` |
| `DB_PORT` | Port MySQL (facultatif, 3306 par défaut) | `3306`, ou `8889` avec MAMP |
| `DB_NAME` | Nom de la base | `mediatheque` |
| `DB_USER` | Utilisateur MySQL | `root` |
| `DB_PASSWORD` | Mot de passe MySQL | `root` avec MAMP par défaut |

Le fichier `.env` contient des identifiants : il est ignoré par Git et ne doit jamais être envoyé sur GitHub.

### 5. Créer le premier compte du personnel

```bash
php creer-admin.php
```

Le script demande le nom, l'adresse e-mail et le mot de passe (12 caractères minimum, saisi sans s'afficher). Le mot de passe est enregistré sous forme d'empreinte (`password_hash`), jamais en clair. Relancer le script avec la même adresse e-mail met à jour le nom et le mot de passe du compte.

## Lancer l'application

```bash
php -S localhost:8000 -t public public/index.php
```

Puis ouvrir <http://localhost:8000>.

Pour se connecter : <http://localhost:8000/connexion>.

## Données de démonstration

Le fichier `database/jeu_de_donnees.sql` crée 25 documents, 5 membres et 6 emprunts (3 en cours, 3 déjà rendus).

| Membre | Carte |
| --- | --- |
| Camille Martin | `CARTE-0001` |
| Lucas Bernard | `CARTE-0002` |
| Sofia Dubois | `CARTE-0003` |
| Hugo Laurent | `CARTE-0004` |
| Emma Moreau | `CARTE-0005` |

Parmi les emprunts en cours, celui de *Germinal* a une date de retour prévue dépassée (25/11/2026) : il apparaît sur la page des retards. Les membres créés ensuite par l'application reçoivent un numéro de carte au format `MQV-AAAA-NNNNN`.

## Règles de gestion

| Règle | Contenu |
| --- | --- |
| RG-02 | Quotas par profil : **Jeune** 4 emprunts dont 1 DVD, **Standard** 3 dont 1 DVD, **Plus** 6 dont 2 DVD |
| RG-03 | Un livre numérique peut être emprunté par plusieurs membres à la fois, mais pas deux fois par le même membre |
| RG-05 | Un emprunt est en retard si la date de retour prévue est strictement avant aujourd'hui |
| RG-10 | Le numéro de carte est attribué par l'application à la création du membre et ne change jamais |
| RG-19 | L'adresse e-mail d'un membre est unique |

**Durées de prêt :** livre 21 jours, DVD 7 jours, magazine 3 jours.

**Références :** préfixe selon le type (`LIV-`, `DVD-`, `MAG-`) suivi d'un numéro.

## Pages et routes

| Méthode | Adresse | Accès | Rôle |
| --- | --- | --- | --- |
| GET | `/` | Public | Accueil (résumé chiffré pour le personnel connecté) |
| GET | `/catalogue` | Public | Liste des documents |
| GET | `/catalogue/{id}` | Public | Fiche d'un document |
| POST | `/catalogue/{id}/emprunter` | Connecté | Enregistrer un emprunt |
| GET, POST | `/connexion` | Public | Formulaire et traitement de la connexion |
| POST | `/deconnexion` | Public | Fermer la session |
| GET | `/admin` | Connecté | Accueil de l'administration |
| GET | `/admin/documents` | Connecté | Liste des documents |
| GET, POST | `/admin/documents/nouveau` | Connecté | Ajouter un document |
| GET, POST | `/admin/documents/{id}/modifier` | Connecté | Modifier un document |
| GET, POST | `/admin/documents/{id}/supprimer` | Connecté | Confirmer et supprimer un document |
| GET | `/admin/membres` | Connecté | Liste des membres |
| GET, POST | `/admin/membres/nouveau` | Connecté | Ajouter un membre |
| GET | `/admin/membres/{id}` | Connecté | Fiche d'un membre |
| POST | `/admin/membres/{id}/profil` | Connecté | Changer le profil d'un membre |
| GET | `/admin/emprunts` | Connecté | Emprunts en cours |
| POST | `/admin/emprunts/{id}/rendre` | Connecté | Enregistrer un retour |
| GET | `/admin/retards` | Connecté | Emprunts en retard |

Toute adresse qui commence par `/admin` exige une connexion, ainsi que l'enregistrement d'un emprunt. Une adresse inconnue affiche une page 404.

## Architecture

Toutes les requêtes passent par `public/index.php` (contrôleur frontal) : session, chargement du `.env`, création des objets, protection des pages, puis appel du routeur.

```text
mediatheque/
├── composer.json
├── creer-admin.php          Création d'un compte du personnel (terminal)
├── .env.example             Modèle de configuration
├── database/
│   ├── schema.sql           Structure de la base
│   └── jeu_de_donnees.sql   Données de démonstration
├── public/
│   └── index.php            Contrôleur frontal : routes et protection
├── src/                     Espace de noms Mediatheque\ (PSR-4)
│   ├── Core/                Router, View, Database
│   ├── Controller/          Reçoivent la requête, appellent le métier, choisissent la vue
│   ├── Model/               Document (abstrait), Livre, LivreNumerique, Dvd, Magazine,
│   │                        Membre, Emprunt, Utilisateur, enums Statut et Profile,
│   │                        interface Empruntable, trait Horodate, Validation
│   ├── Repository/          Interfaces et implémentations PDO : tout le SQL est ici
│   ├── Service/             Bibliotheque : règles d'emprunt et de retour (transactions)
│   ├── Factory/             DocumentFactory : ligne de base vers le bon objet
│   └── Exception/           Erreurs métier (limite atteinte, document indisponible...)
├── templates/               Gabarits PHP (layout, catalogue, admin, auth, erreur)
└── var/log/app.log          Journal des erreurs techniques
```

**Chemin d'une requête :** `index.php` → protection des pages → `Router` → contrôleur → repository ou service → `View` → gabarit inséré dans `layout.php`.

**Points techniques :**

- **Chargement automatique :** Composer associe `Mediatheque\` au dossier `src/` (PSR-4). Aucun `require` de classe n'est nécessaire.
- **Modèle objet :** `Document` est une classe abstraite dont héritent les quatre types. Chaque type définit sa durée de prêt et son préfixe (polymorphisme).
- **Accès aux données :** PDO avec requêtes préparées. Chaque repository implémente une interface, ce qui isole le SQL du reste du code.
- **Transactions :** un emprunt ou un retour modifie les tables `documents` et `emprunts` en une seule transaction. Le document est passé à « emprunté » par un `UPDATE` conditionnel, et une contrainte d'unicité en base interdit deux emprunts en cours sur le même exemplaire.
- **Formulaires :** après un POST réussi, redirection 303 et message affiché une seule fois (Post/Redirect/Get).

## Sécurité

- **Injection SQL :** requêtes préparées avec paramètres nommés.
- **XSS :** tout texte affiché est passé par `htmlspecialchars()`.
- **Mots de passe :** stockés sous forme d'empreinte avec `password_hash()` et vérifiés avec `password_verify()`.
- **Session :** nouvel identifiant à la connexion (`session_regenerate_id`), session détruite à la déconnexion.
- **Accès :** les pages d'administration et l'enregistrement d'un emprunt exigent un utilisateur connecté.
- **Configuration :** identifiants de base dans `.env`, hors du dépôt Git.
- **Erreurs :** `display_errors` désactivé ; les erreurs sont écrites dans `var/log/app.log` et le visiteur voit une page d'erreur neutre.

## Dépannage

| Problème | Piste |
| --- | --- |
| Page blanche ou « Erreur 500 » | Lire la dernière ligne de `var/log/app.log` |
| `Class ... not found` | Lancer `composer install`, puis vérifier que le nom du fichier respecte la casse du nom de la classe |
| `SQLSTATE[HY000] [2002]` ou `[1045]` | Vérifier `DB_HOST`, `DB_PORT` (8889 avec MAMP) et les identifiants dans `.env` |
| `Table 'mediatheque.utilisateurs' doesn't exist` | Importer `database/schema.sql` |
| `creer-admin.php` ne trouve pas `.env` | Lancer la commande depuis la racine du projet |
| Mise en forme absente | Le script Tailwind est chargé depuis un CDN : vérifier la connexion Internet |

## Limites et évolutions prévues

- Réservations : le quota existe dans les profils mais n'est pas encore appliqué.
- Pénalités ou suspension pour un membre en retard, prolongation d'un prêt.
- Protection CSRF des formulaires et limitation des tentatives de connexion.
- Rôles différents pour le personnel et page de gestion des comptes.
- Tests automatisés (PHPUnit) sur les règles d'emprunt.
- Pagination et recherche dans le catalogue.
- Tailwind compilé plutôt que chargé par son script navigateur.

## Auteur

LASSON Jérémy, projet de formation.

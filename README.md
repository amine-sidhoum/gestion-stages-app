# Gestion des Stages et Stagiaires

## Présentation

**Gestion des Stages et Stagiaires** est une application de gestion des demandes de stage, des stagiaires, des services d'accueil et des périodes de stage, développée avec **Laravel** et des interfaces **HTML et CSS** (avec **Tailwind CSS** et **Vite**), puis encapsulée en application de bureau via **Electron**.

Le projet réunit la logique métier et la gestion des données avec une fenêtre bureau dédiée afin de centraliser le suivi administratif des stages.

L'objectif est de faciliter le traitement des demandes, l'organisation des services, le suivi des stagiaires et l'exécution de l'application dans un environnement bureau pratique.

## Fonctionnalités

- Authentification administrateur (connexion et déconnexion) et gestion des paramètres du compte (nom et mot de passe).
- Gestion des demandes de stage : soumission de demandes (avec possibilité d'ajouter un CV), recherche par CNE ou code Massar, filtrage par statut ou service, acceptation, refus, réinitialisation en attente, masquage et restauration.
- Gestion des stagiaires : consultation, recherche par CNE ou Massar, filtrage (en cours, terminé, par service), mise à jour automatique de l'état (`En cours` / `Terminé`) selon la date de fin, détection des anciens stagiaires, modification des données, masquage/restauration et vue d'impression (`print-demande`).
- Gestion des services : ajout, modification, suppression, consultation détaillée d'un service (stagiaires et demandes en attente associés) et suivi du nombre de stagiaires en cours.
- Tableau de bord : affichage des compteurs (demandes en attente, stagiaires en cours, services).
- Exécution dans une fenêtre bureau via Electron.

## Technologies et versions

### Backend et logique métier
- PHP ^8.2
- Laravel ^12.0
- Base de données configurée via `.env`

### Interfaces utilisateur
- HTML et CSS
- Tailwind CSS ^4.0.0
- Vite ^7.0.7

### Application Desktop
- Electron (`electron.cjs`) ^44.3.0
- Electron Builder ^26.15.3 (version du projet : `1.0.0`)

## Prérequis

Avant de lancer le projet, assurez-vous d'avoir installé :

- PHP ^8.2 et Composer.
- Node.js et npm.
- Une base de données configurée dans le fichier `.env`.

## Installation et lancement

### 1. Cloner le dépôt

Ouvrez un terminal et clonez le projet :

```bash
git clone [https://github.com/amine-sidhoum/gestion-stages-app.git](https://github.com/amine-sidhoum/gestion-stages-app.git)
cd gestion-stages-app
```

### 2. Installer les dépendances et préparer l'environnement

Installez les dépendances PHP et Node.js :

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate
npm install
```

### 3. Lancer l'application

Lancez le serveur Laravel :

```bash
php artisan serve
```

Dans un autre terminal, démarrez Vite :

```bash
npm run dev
```

Ouvrez ensuite l'application bureau Electron :

```bash
npm run electron
```

## Principe de fonctionnement

Laravel gère l'authentification, les routes, les contrôleurs, les modèles, la validation des données, l'upload des CV et les vues HTML/CSS.

Vite et Tailwind CSS assurent la gestion des ressources front-end.

Electron (`electron.cjs`) encapsule l'application dans une fenêtre bureau dédiée pour une utilisation directe sur poste de travail.

## Auteur

**Mohammed Amine Sidhoum**

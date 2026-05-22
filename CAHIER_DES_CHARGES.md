# Cahier des Charges — CarMaintenance

**Application web de gestion et de suivi de l'entretien des véhicules**

| Information       | Détail                                  |
|-------------------|------------------------------------------|
| Nom du projet     | CarMaintenance                           |
| Type              | Application web (LAMP)                   |
| Plateforme cible  | Navigateurs web modernes (desktop / mobile) |
| Environnement     | XAMPP (Apache, MySQL, PHP)               |
| Auteur            | Chouaib Zhaifa                           |
| Date              | 2026-05-16                               |
| Version           | 1.0                                      |

---

## 1. Présentation du projet

### 1.1 Contexte

Les propriétaires de véhicules font face à une multitude d'opérations d'entretien
récurrentes (vidanges, changement de pneus, freins, assurances, vignettes, visites
techniques, etc.). En l'absence d'un outil centralisé, ces informations sont
dispersées (factures papier, agendas, mémoire) ce qui entraîne des oublis, des
pannes évitables, et un suivi budgétaire approximatif.

### 1.2 Problématique

- Comment centraliser toutes les opérations d'entretien d'un ou plusieurs véhicules ?
- Comment être alerté automatiquement avant l'échéance d'une opération
  (kilométrage atteint ou date dépassée) ?
- Comment visualiser les dépenses par véhicule, par catégorie, sur une période donnée ?

### 1.3 Objectifs

**Objectif général :** Concevoir et développer une application web permettant
aux utilisateurs de gérer l'entretien de leurs véhicules de manière centralisée,
avec un système de rappels intelligents et de reporting.

**Objectifs spécifiques :**
- Permettre l'enregistrement et le suivi de plusieurs véhicules par utilisateur.
- Historiser chaque opération d'entretien (date, kilométrage, coût, type, notes).
- Générer automatiquement des rappels selon les règles définies.
- Produire des rapports statistiques (dépenses mensuelles, par catégorie, etc.).
- Offrir une interface d'administration pour la gestion globale de la plateforme.

---

## 2. Périmètre fonctionnel

### 2.1 Acteurs

| Acteur            | Rôle |
|-------------------|------|
| **Visiteur**      | Personne non connectée. Peut s'inscrire ou se connecter. |
| **Utilisateur**   | Compte standard. Gère ses véhicules, opérations, rappels et son profil. |
| **Abonné Premium**| Utilisateur ayant souscrit à un abonnement (activation manuelle par contact). |
| **Administrateur**| Gère les utilisateurs, supervise l'activité, configure la plateforme. |

### 2.2 Besoins fonctionnels

#### F1 — Authentification et gestion de compte
- F1.1 Inscription par email et mot de passe.
- F1.2 Connexion sécurisée (sessions PHP, hash bcrypt).
- F1.3 Authentification via Google OAuth 2.0 *(prévue / optionnelle)*.
- F1.4 Déconnexion.
- F1.5 Modification du profil (nom, photo, email).
- F1.6 Changement de mot de passe.
- F1.7 Réinitialisation de mot de passe oublié *(à implémenter)*.

#### F2 — Gestion des véhicules
- F2.1 Ajout d'un véhicule (marque, modèle, année, immatriculation, kilométrage, photo).
- F2.2 Consultation de la liste des véhicules de l'utilisateur.
- F2.3 Modification des informations d'un véhicule.
- F2.4 Suppression d'un véhicule (suppression en cascade des opérations associées).
- F2.5 Upload d'une image pour chaque véhicule.

#### F3 — Gestion des opérations d'entretien
- F3.1 Ajout d'une opération (type, date, kilométrage, coût, notes).
- F3.2 Consultation de l'historique complet par véhicule.
- F3.3 Filtrage par type, période, véhicule.
- F3.4 Modification / suppression d'une opération.
- F3.5 Catégorisation par type (vidange, freins, pneus, etc.) issus de la table `types_operations`.

#### F4 — Système de rappels
- F4.1 Création automatique de rappels lors de l'ajout d'opérations récurrentes.
- F4.2 Définition de règles (date d'échéance, kilométrage cible).
- F4.3 Liste des rappels actifs (via la vue `vue_rappels_actifs`).
- F4.4 Notifications visuelles dans l'application lorsque l'échéance approche.
- F4.5 Marquage d'un rappel comme « traité ».

#### F5 — Rapports et statistiques
- F5.1 Tableau de bord avec indicateurs clés (nombre de véhicules, opérations, dépenses totales).
- F5.2 Graphique des dépenses mensuelles (vue `vue_depenses_mensuelles`).
- F5.3 Statistiques par véhicule (vue `vue_stats_vehicules`).
- F5.4 Répartition des dépenses par catégorie d'opération.
- F5.5 Export PDF / impression des rapports.

#### F6 — Notifications
- F6.1 Génération automatique de notifications système (rappel imminent, opération ajoutée).
- F6.2 Centre de notifications consultable depuis le menu principal.
- F6.3 Marquage lu/non lu.

#### F7 — Abonnement
- F7.1 Affichage du statut d'abonnement (gratuit / premium).
- F7.2 Demande d'activation Premium par contact (toast `showSubscribeContact()`).
- F7.3 Activation manuelle effectuée par l'administrateur.

> *Note : l'intégration Stripe a été volontairement écartée. Le modèle de
> souscription est manuel pour éviter la complexité d'une intégration de paiement.*

#### F8 — Espace administration
- F8.1 Tableau de bord administrateur.
- F8.2 Gestion des utilisateurs (consultation, activation/désactivation, changement de rôle).
- F8.3 Consultation des journaux d'activité (`logs_activite`).
- F8.4 Téléchargement des logs.
- F8.5 Paramètres globaux (`admin_settings`).
- F8.6 Gestion des abonnements (activation Premium manuelle).

---

## 3. Besoins non fonctionnels

### 3.1 Performance
- Temps de chargement d'une page < 2 secondes en conditions normales.
- Requêtes SQL optimisées (jointures explicites, index sur clés étrangères).
- Utilisation de vues SQL pour les agrégats récurrents.

### 3.2 Sécurité
- Mots de passe hachés avec `password_hash()` (bcrypt).
- Requêtes préparées PDO contre les injections SQL.
- Échappement systématique avec `htmlspecialchars()` contre le XSS.
- Validation côté serveur de toutes les entrées utilisateur.
- Sessions PHP sécurisées, déconnexion explicite.
- Vérification du rôle administrateur avant accès aux pages sensibles.
- Protection CSRF sur les formulaires sensibles *(à compléter si manquant)*.

### 3.3 Ergonomie
- Interface en français, simple, intuitive.
- Design responsive (desktop, tablette, mobile).
- Charte graphique cohérente (logo, palette navy/bleu).
- Retours utilisateurs (toasts, messages d'erreur explicites).

### 3.4 Compatibilité
- Navigateurs : Chrome, Firefox, Edge, Safari (versions récentes).
- Affichage adaptatif sur écrans de 320 px à 1920 px de largeur.

### 3.5 Maintenabilité
- Code organisé : pages principales à la racine, traitements dans `actions/`.
- Fichier `config.php` centralisé pour la connexion BDD.
- Pas de dépendance externe (pas de Composer) — uniquement PHP natif et PDO.
- Documentation technique incluse (`DOCUMENTATION.md`, `DOCUMENTATION.tex`).

### 3.6 Portabilité
- Déploiement sur tout serveur LAMP / XAMPP / WAMP.
- Base de données exportable en SQL pour migration.

---

## 4. Contraintes techniques

### 4.1 Pile technologique

| Couche       | Technologie                          |
|--------------|---------------------------------------|
| Serveur web  | Apache (via XAMPP)                   |
| Langage      | PHP 8.x (natif, sans framework)      |
| Base de données | MySQL / MariaDB                   |
| Accès BDD    | PDO avec requêtes préparées          |
| Front-end    | HTML5, CSS3, JavaScript vanilla      |
| Auth externe | Google OAuth 2.0 (manuel, sans librairie) |

### 4.2 Contraintes imposées

- **Pas de Composer ni de librairies PHP externes.** Toute fonctionnalité doit
  être réalisée en PHP natif (`file_get_contents`, `curl`, `PDO`, etc.).
- **Pas d'intégration Stripe** ni de paiement en ligne.
- **Hébergement local (XAMPP)** durant le développement et la démonstration.
- **Charte de nommage :** l'application s'appelle **CarMaintenance**
  (le dossier `car_tune/` est un nom hérité interne).

---

## 5. Architecture de la base de données

Base : **`carmaintenance_database`**

### 5.1 Tables principales

| Table                  | Rôle |
|------------------------|------|
| `users`                | Comptes utilisateurs (incl. `google_id`, `photo_url`) |
| `vehicles`             | Véhicules enregistrés par chaque utilisateur |
| `operations`           | Opérations d'entretien réalisées |
| `types_operations`     | Catalogue des types d'entretien (vidange, freins, …) |
| `rappels`              | Rappels programmés liés aux opérations |
| `subscriptions`        | Statut d'abonnement (free / premium) |
| `notifications`        | Notifications système destinées aux utilisateurs |
| `logs_activite`        | Journal d'activité (audit) |
| `admin_settings`       | Paramètres globaux modifiables par l'admin |

### 5.2 Vues SQL

| Vue                          | Rôle |
|------------------------------|------|
| `vue_depenses_mensuelles`    | Agrégation des coûts par mois et par véhicule |
| `vue_rappels_actifs`         | Rappels non traités, ordonnés par échéance |
| `vue_stats_vehicules`        | Statistiques globales par véhicule |

---

## 6. Architecture logicielle

```
car_tune/
├── auth.php              # Connexion / inscription (+ Google OAuth)
├── index.php             # SPA principale : dashboard, opérations, rappels, etc.
├── admin.php             # Panneau d'administration
├── edit_vehicle.php      # Édition d'un véhicule
├── logout.php            # Déconnexion
├── config.php            # Connexion BDD + constantes OAuth
├── actions/              # Traitements POST / AJAX
│   ├── add_vehicle.php
│   ├── add_operation.php
│   ├── edit_vehicle.php
│   ├── change_password.php
│   ├── update_profile.php
│   ├── rappels.php
│   ├── reports.php
│   ├── notifications.php
│   ├── notify_helper.php
│   ├── subscription_status.php
│   └── download_logs.php
├── assets/               # Logo et images
├── uploads/vehicles/     # Photos uploadées par les utilisateurs
├── *.css                 # Feuilles de styles (auth, admin, notifications, subscription, principal)
└── *.js                  # Scripts client (script, rappels, reports, admin, notifications)
```

---

## 7. Cas d'utilisation principaux

### UC1 — Ajouter un véhicule
1. L'utilisateur clique sur « Ajouter un véhicule ».
2. Il remplit le formulaire (marque, modèle, année, immatriculation, km, photo).
3. Le système valide les données côté serveur.
4. Le véhicule est enregistré dans `vehicles`.
5. Une notification de confirmation s'affiche.

### UC2 — Enregistrer une opération
1. L'utilisateur sélectionne un véhicule.
2. Il clique sur « Nouvelle opération » et choisit un type.
3. Il saisit la date, le kilométrage et le coût.
4. Le système enregistre dans `operations`.
5. Si le type est récurrent, un rappel est généré automatiquement dans `rappels`.

### UC3 — Consulter les rappels
1. L'utilisateur ouvre la section « Rappels ».
2. Le système interroge `vue_rappels_actifs`.
3. Les rappels sont affichés triés par échéance, avec un code couleur (urgent / proche / lointain).

### UC4 — Générer un rapport
1. L'utilisateur ouvre l'onglet « Rapports ».
2. Il sélectionne une période et/ou un véhicule.
3. Le système agrège via les vues SQL et renvoie les données en JSON.
4. Le client affiche des graphiques (dépenses mensuelles, répartition par catégorie).

### UC5 — Administration des utilisateurs
1. L'administrateur se connecte sur `admin.php`.
2. Il consulte la liste des utilisateurs.
3. Il peut activer/désactiver un compte, changer un rôle, ou activer Premium.
4. Chaque action est journalisée dans `logs_activite`.

---

## 8. Livrables

- Code source complet de l'application (PHP, CSS, JS).
- Script SQL de création de la base (`carmaintenance_database`).
- Documentation technique :
  - `DOCUMENTATION.md` — version Markdown.
  - `DOCUMENTATION.tex` — version académique LaTeX.
  - `CAHIER_DES_CHARGES.md` — présent document.
- Rapport de projet de fin d'études (`rapport_pfe.html`).
- Présentation de soutenance.

---

## 9. Planning prévisionnel

| Phase                          | Durée estimée |
|--------------------------------|---------------|
| Analyse des besoins            | 1 semaine     |
| Conception (UML, BDD)          | 1 semaine     |
| Développement back-end         | 3 semaines    |
| Développement front-end        | 2 semaines    |
| Tests et corrections           | 1 semaine     |
| Rédaction du rapport           | 1 semaine     |
| **Total**                      | **~ 9 semaines** |

---

## 10. Évolutions futures envisagées

- **Réinitialisation du mot de passe** par email (table `password_reset_tokens` à créer).
- **Configuration des identifiants Google OAuth** (`GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET`).
- Application mobile compagnon (Android / iOS).
- Notifications push / email réelles (au lieu de notifications internes seulement).
- Reconnaissance OCR de factures pour saisie automatique des opérations.
- Multi-langue (anglais, arabe).
- Géolocalisation des garages partenaires.

---

*Fin du cahier des charges.*

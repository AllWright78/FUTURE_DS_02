# Mini CRM — Gestion des leads clients

Task 2 du programme **Future Interns — Full Stack Web Development**.
Application de gestion des leads générés par le formulaire de contact/réservation
du site vitrine **Hôtel Élégance** (Task 3).

## Stack
- Frontend : HTML / CSS / JavaScript (rendu côté serveur en PHP)
- Backend : PHP (PDO), sessions natives pour l'authentification
- Base de données : MySQL / MariaDB

## Fonctionnalités
- Connexion sécurisée (mot de passe haché avec `password_hash`)
- Tableau de bord : liste des leads, compteurs par statut, recherche et filtre par statut
- Ajout d'un lead (formulaire manuel, en plus de ceux reçus depuis le site vitrine)
- Fiche lead : coordonnées, changement de statut (nouveau / contacté / converti / perdu),
  notes horodatées et dates de relance

## Installation locale (XAMPP / WAMP / MAMP)
1. Copier le dossier `mini-crm/` dans `htdocs/` (ou équivalent).
2. Créer la base de données en important `database.sql` :
   ```bash
   mysql -u root -p < database.sql
   ```
3. Ajuster les identifiants dans `config/database.php` si nécessaire.
4. Ouvrir `http://localhost/mini-crm/login.php`.
5. Se connecter avec le compte de démonstration :
   - Email : `admin@minicrm.tg`
   - Mot de passe : `Admin@123`

   ⚠️ Le hash fourni dans `database.sql` est un exemple. Générez le vôtre avant un
   déploiement réel :
   ```php
   <?php echo password_hash('VotreMotDePasse', PASSWORD_DEFAULT);
   ```

## Arborescence
```
mini-crm/
├── config/database.php     # connexion PDO
├── includes/                # auth, header, footer partagés
├── assets/css/style.css     # interface admin
├── login.php / logout.php
├── index.php                 # tableau de bord
├── lead_add.php               # création manuelle d'un lead
├── lead_view.php               # fiche lead : statut + notes/relances
└── database.sql
```

## Lien avec le Task 3 (Hôtel Élégance)
Le formulaire de réservation du site vitrine `hotel-elegance/index.html` est conçu pour
alimenter la table `leads` (colonnes `name`, `email`, `phone`, `interest`, `source`).
En production, le `<form id="bookingForm">` du site enverrait ses données vers un
point d'entrée PHP (`POST /api/leads.php`) insérant directement dans cette table.

## Site vitrine Hôtel Élégance (Task 3)
Le site vitrine est disponible directement à la racine du dépôt :

- `index.html` : page d'accueil de l'hôtel
- `css/style.css` : styles du site vitrine
- `js/script.js` : interactions côté client
- `images/` : galerie d'images

Ouvrir `index.html` dans un navigateur pour consulter le site sans serveur PHP.
## Documentation du site vitrine Hôtel Élégance

Task 3 du programme **Future Interns — Full Stack Web Development**.
Site vitrine one-page pour un établissement hôtelier fictif basé à Lomé, Togo,
construit pour démontrer un cas réel de site pour une entreprise locale (thème "Local Business Website & Live Pitch").

## Stack
HTML5 / CSS3 (design système emeraude & laiton, police Fraunces + Work Sans) / JavaScript vanilla.

## Structure
```
hotel-elegance/
├── index.html
├── css/style.css
└── js/script.js
```

## Fonctionnalités
- Page d'accueil avec présentation de l'hôtel, chiffres clés
- Section "L'expérience" (histoire, accueil, restauration, bien-être)
- Trois formules d'hébergement avec tarifs indicatifs
- Grille de services / équipements
- Galerie d'ambiance
- Témoignages clients
- Formulaire de réservation avec validation des dates côté client
  (conçu pour transmettre ses données au Mini CRM du Task 2)

## Aperçu
Ouvrir `index.html` dans un navigateur — aucune dépendance serveur nécessaire.

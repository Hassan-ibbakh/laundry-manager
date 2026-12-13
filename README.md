# Laundry Manager

Application Laravel 12 (« Nadif ») pour la gestion de blanchisseries au Maroc, avec administration, connexion des blanchisseries, prise de commandes, suivi public par lien, génération de PDF / tickets et envoi WhatsApp. L'interface des blanchisseries est en arabe (RTL), les montants en DH.

## Description

Ce projet est une plateforme de gestion pour une laverie :

- administration centralisée des blanchisseries
- authentification des blanchisseries
- gestion des clients et des commandes
- mise à jour du statut de commande (`received`, `cleaning`, `ready`, `delivered`)
- suivi du paiement (`paid` / `unpaid`) et de la livraison (avec adresse)
- génération d'un bon de commande PDF (A4) et d'un ticket thermique (80 mm)
- suivi public des commandes via un `tracking_token`
- partage de la commande par WhatsApp

## Technologies

- PHP 8.2+ et Laravel 12
- Blade / Laravel MVC
- Vite + Tailwind CSS
- TCPDF pour les PDF (police DejaVu Sans, support de l'arabe RTL)
- MySQL ou SQLite

## Fonctionnalités principales

### Authentification

- `admin` pour gérer les blanchisseries
- `laundry` pour les comptes de blanchisserie
- middleware de protection `auth.admin` et `auth.laundry`

### Gestion des blanchisseries

- pages d'administration pour créer, afficher, modifier et supprimer les blanchisseries
- chaque blanchisserie possède une adresse e-mail, un téléphone, un mot de passe et un statut actif
- une blanchisserie qui a des commandes ne peut pas être supprimée, seulement désactivée (l'historique est conservé)
- une blanchisserie désactivée est déconnectée immédiatement, même si sa session est encore ouverte

### Gestion des clients

- chaque blanchisserie peut créer, modifier et supprimer ses clients
- un client a un nom **ou** un téléphone (au moins l'un des deux), plus e-mail et adresse optionnels
- le téléphone est unique par blanchisserie
- un client lié à des commandes ne peut pas être supprimé
- recherche / autocomplétion côté blanchisserie

### Gestion des commandes

- création de commande en deux étapes (panier d'articles, puis client et validation)
- client existant, ou nouveau client créé automatiquement à partir du nom ou du téléphone
- chaque article peut combiner plusieurs services : `تصبين`, `مصلوح`, `صباغة`, `أفرشة`, `توصيل`
- par article : type, couleur, dimensions (H×L), quantité, prix unitaire
- les tapis (`أفرشة`) sont facturés au mètre (pas de 0,5 m) ; les autres services à la pièce (quantité entière)
- génération automatique de `order_number` (`ORD-AAAA-00001`) et `tracking_token`

### Suivi public

- URL publique `suivi/{tracking_token}`
- permet à un client de consulter l’état de sa commande sans authentification

### PDF et WhatsApp

- PDF A4 via `OrderController::pdf()` (vue `resources/views/laundry/orders/pdf.blade.php`)
- ticket 80 mm via `OrderController::ticket()` (vue `resources/views/laundry/orders/ticket.blade.php`)
- partage de l’état de commande et du lien de suivi via WhatsApp (uniquement si le client a un numéro de téléphone)

## Structure du projet

- `app/Http/Controllers/Admin/` : contrôleurs d'administration
- `app/Http/Controllers/Laundry/` : contrôleurs pour les blanchisseries
- `app/Http/Controllers/TrackingController.php` : page de suivi public
- `app/Models/` : modèles Eloquent (`Laundry`, `Client`, `Order`, `OrderItem`, `Admin`)
- `database/migrations/` : schéma des tables
- `resources/views/` : vues Blade
- `routes/web.php` : routes principales

## Pages / Interfaces

- `admin/login` : page de connexion admin (`resources/views/admin/login.blade.php`)
- `admin/dashboard` : tableau de bord admin (`resources/views/admin/dashboard.blade.php`)
- `admin/laundries/create` : création de blanchisserie (`resources/views/admin/laundries/create.blade.php`)
- `admin/laundries/{id}/edit` : modification de blanchisserie (`resources/views/admin/laundries/edit.blade.php`)
- `laundry/login` : connexion blanchisserie (`resources/views/laundry/login.blade.php`)
- `laundry/dashboard` : tableau de bord blanchisserie (`resources/views/laundry/dashboard.blade.php`)
- `laundry/clients` : liste des clients (`resources/views/laundry/clients/index.blade.php`)
- `laundry/clients/create` : création de client (`resources/views/laundry/clients/create.blade.php`)
- `laundry/clients/{id}/edit` : modification de client (`resources/views/laundry/clients/edit.blade.php`)
- `laundry/orders` : liste des commandes (`resources/views/laundry/orders/index.blade.php`)
- `laundry/orders/create` : création de commande (`resources/views/laundry/orders/create.blade.php`)
- `laundry/orders/{id}` : détail de commande (`resources/views/laundry/orders/show.blade.php`)
- `laundry/orders/{id}/pdf` et `laundry/orders/{id}/ticket` : PDF A4 et ticket 80 mm
- `suivi/{tracking_token}` : suivi public de la commande (`resources/views/tracking/show.blade.php`)
- `suivi/{tracking_token}/pdf` : PDF public de la commande

## Installation

### Prérequis

- PHP 8.2+
- Composer
- Node.js + npm
- Base de données MySQL ou SQLite

### Étapes

1. Cloner le projet

```bash
git clone <repository-url>
cd laundry-manager
```

2. Installer les dépendances PHP

```bash
composer install
```

3. Installer les dépendances frontend

```bash
npm install
```

4. Copier et configurer l’environnement

```bash
cp .env.example .env
php artisan key:generate
```

5. Configurer la base de données dans `.env`

- `DB_CONNECTION=mysql` ou `sqlite`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

6. Lancer les migrations et créer le compte admin

```bash
php artisan migrate
php artisan db:seed
```

Le seeder crée l'admin à partir de `ADMIN_EMAIL` et `ADMIN_PASSWORD` (obligatoires en production).

7. Compiler les assets

```bash
npm run build
```

### Commandes utiles

- `php artisan serve` : démarre le serveur de développement
- `npm run dev` : lance Vite en mode développement
- `php artisan test` : exécute les tests Laravel

## Commandes Composer définies

- `composer setup` : installe les dépendances, crée `.env`, génère la clé d’application, exécute les migrations, installe npm et compile
- `composer dev` : lance le serveur, l’écoute de la queue, pail, et Vite en parallèle
- `composer test` : nettoie la config et exécute les tests

## Environnements spéciaux

- `admin` : gestion des blanchisseries
- `laundry` : gestion des clients, commandes et PDF
- `suivi/{tracking_token}` : suivi public

## Notes

- Si `npm` n’est pas reconnu, installez Node.js depuis https://nodejs.org et redémarrez PowerShell.
- Si vous utilisez SQLite, créez le fichier `database/database.sqlite` et mettez `DB_CONNECTION=sqlite` dans `.env`.

## Licence

Projet open-source sous licence MIT.

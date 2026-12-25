# MiniGestion

Application web de gestion développée avec **Laravel**, **Blade** et **Tailwind CSS** : boutique, commandes, tâches, employés et paie.
Projet d'apprentissage et de portfolio, entièrement testé (Pest) et responsive (thème sombre ou clair).

## Fonctionnalités

- Inscription, connexion, mots de passe cryptés
- 4 rôles (visiteur, utilisateur, admin, super-admin) avec Gates, Policies et middleware
- Tâches : CRUD, pagination
- Produits : images, recherche avec suggestions, filtres, cache
- Commandes : achat avec gestion du stock (transactions), modification, annulation, statuts
- Employés : paiement individuel ou groupé via des **Jobs** en file d'attente, historique, export PDF, contrat privé
- Mails (Mailable Markdown), notifications (mail + base de données)
- Localisation FR / EN, thème sombre ou clair, interface responsive
- Assistant d'aide flottant branché sur l'API Claude (clé côté serveur, débit limité)

## Installation

```bash
git clone https://github.com/djibriltamo/minigestion.git
cd minigestion
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run dev
```

Dans d'autres onglets du terminal :

```bash
php artisan queue:work      # paiements groupés, mails, notifications
```

Les mails de développement sont visibles dans [Mailpit](https://mailpit.axllent.org/) (`brew install mailpit`).
L'assistant IA est optionnel : renseignez `ANTHROPIC_API_KEY` dans `.env`.

## Comptes de test (mot de passe : `password`)

| Rôle | Email |
|---|---|
| Visiteur | visitor@example.com |
| Utilisateur | user@example.com |
| Administrateur | admin@example.com |
| Super-administrateur | super-admin@example.com |

## Tests

```bash
php artisan test
```

## Stack

PHP · Laravel · SQLite/MySQL · Tailwind CSS v4 · Vite · Pest · DomPDF · Mailpit

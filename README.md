# 📦 Gestion de Stock

Système moderne de gestion de stock développé avec Laravel 12, Inertia.js et Vue 3.

## 🚀 Fonctionnalités

- **Tableau de Bord** : Vue d'ensemble des statistiques de stock.
- **Gestion des Produits** : CRUD complet des produits avec suivi des prix et quantités.
- **Gestion des Catégories** : Organisation des produits par catégories.
- **Gestion des Clients** : Suivi des clients et de leurs informations.
- **Mouvements de Stock** : Suivi rigoureux des entrées et sorties de stock.
- **Authentification** : Système sécurisé via Laravel Breeze.

## 🛠️ Stack Technique

- **Backend** : [Laravel 12](https://laravel.com)
- **Frontend** : [Vue.js 3](https://vuejs.org) avec [Inertia.js](https://inertiajs.com)
- **Styling** : [Tailwind CSS](https://tailwindcss.com)
- **Base de données** : SQLite (par défaut)

## ⚙️ Installation

1. **Cloner le repository** :

    ```bash
    git clone <repository-url>
    cd gestion-stock
    ```

2. **Installer les dépendances** :

    ```bash
    composer install
    npm install
    ```

3. **Configuration de l'environnement** :

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Migrations et Seeders** :

    ```bash
    php artisan migrate --seed
    ```

5. **Lancer le projet** :
    ```bash
    npm run dev
    # Dans un autre terminal
    php artisan serve
    ```

## 📄 Licence

Ce projet est sous licence MIT.

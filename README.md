# Crèmeries

Application web en PHP (MVC) pour trouver des crèmeries indépendantes au Canada et commander leurs produits.

Projet Web 1 (582-32W-MA) – Annick Tremblay et Amélie Hénault

## D'où vient le projet

Le design vient de notre projet du cours UX/UI, cone-pistache, qui était fait en Go avec une base SQLite.
Pour ce cours, on garde le CSS, les images et le JavaScript, mais on refait le serveur en PHP orienté objet (MVC), avec Twig pour les pages et MySQL pour la base de données.

## Installation

1. `composer install`
2. Copier `config.example.php` en `config.php` et mettre ses accès MySQL.
3. Dans MySQL Workbench, exécuter `sql/schema_cremeries.sql`, puis `sql/seed_cremeries.sql`.
4. Lancer le site : `php -S localhost:8000 router.php`
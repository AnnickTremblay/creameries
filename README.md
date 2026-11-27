# Crèmeries

Application web PHP MVC pour découvrir des crèmeries indépendantes et commander leurs produits.
Projet Web 1 (582-32W-MA) : Annick Tremblay et Amélie Hénault.

## Migration : de Go à PHP MVC

Notre projet du cours UX/UI, **cone-pistache**, avait un serveur en Go.
Nous gardons son design et refaisons tout le serveur en PHP MVC, comme le demande le devis.

| | cone-pistache (avant) | Crèmeries (maintenant) |
|---|---|---|
| Serveur | Go | PHP orienté objet, MVC |
| Gabarits | Go (`.gotmpl`) | Twig |
| Base de données | — | MySQL avec PDO, 13 tables |
| Design (CSS, images, JS) | ✅ | ✅ conservé |

## Installation

1. `composer install`
2. Copier `config.example.php` en `config.php` et y mettre les accès à la base.
3. Exécuter les scripts SQL du dossier `sql/` dans MySQL.
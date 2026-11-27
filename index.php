<?php
// Point d'entrée du site : toutes les pages passent par ce fichier.

// Démarre la session une seule fois, pour tout le site.
session_start();
require_once 'vendor/autoload.php';
require_once 'config.php';
require_once 'routes/web.php';

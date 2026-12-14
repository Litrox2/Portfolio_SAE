<?php

use App\Kernel;

// Point d'entrée HTTP : Symfony Runtime crée le Kernel à partir des variables d'environnement.
// Charge l'autoloader et le runtime installés par Composer.
require_once dirname(__DIR__).'/vendor/autoload_runtime.php';

return static function (array $context) {
    // Crée le Kernel selon l'environnement (dev/prod) et le mode de débogage configurés.
    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};

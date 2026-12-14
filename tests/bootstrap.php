<?php

use Symfony\Component\Dotenv\Dotenv;

// Charge l'autoloader Composer et les variables .env avant chaque test.
require dirname(__DIR__).'/vendor/autoload.php';

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}

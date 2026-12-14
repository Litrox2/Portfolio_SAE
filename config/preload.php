<?php

// Précharge en production les listes de classes générées avec le cache Symfony.
foreach (glob(dirname(__DIR__).'/var/cache/prod/*.preload.php') ?: [] as $file) {
    require $file;
}

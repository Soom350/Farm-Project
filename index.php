<?php

/**
 * Point d’entrée si le vhost Apache pointe sur la racine du dépôt
 * plutôt que sur public/. Le vrai front controller Laravel est public/index.php.
 */
require __DIR__.'/public/index.php';

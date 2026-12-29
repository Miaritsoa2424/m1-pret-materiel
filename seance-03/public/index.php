<?php
require __DIR__ . '/../src/config.php';
require RACINE . 'src/actions.php';
require RACINE . 'src/router.php';
require RACINE . 'src/db.php';

$routes = require RACINE . 'src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);


<?php

require __DIR__ . '/../src/actions.php';
require __DIR__ . '/../src/router.php';
require __DIR__ . '/../src/db.php';

$routes = require __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);


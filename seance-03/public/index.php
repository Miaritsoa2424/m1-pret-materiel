<?php
header('Content-Type: text/plain; charset=UTF-8');


require __DIR__ . '/../src/actions.php';
require __DIR__ . '/../src/router.php';

$routes = require __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);


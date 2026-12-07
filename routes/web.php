<?php
declare(strict_types=1);

$router = new Router();
$router->get('/', [HomeController::class, 'index']);

return $router;

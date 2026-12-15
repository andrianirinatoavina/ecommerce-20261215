<?php

declare(strict_types=1);

use App\Controller\WelcomeController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Model\WelcomeModel;
use flight\net\Router;

/** @var \flight\Engine $app */
/** @var Router $router */
$controller = new WelcomeController($app, new WelcomeModel());

$router->group('', function (Router $router) use ($controller): void {
    $router->get('/', [$controller, 'index']);
}, [SecurityHeadersMiddleware::class]);

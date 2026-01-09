<?php
require_once "./app/core/Autoloading.php";
use App\Core\Container\ServiceContainer;
use App\Core\Http\Exception\Request;
use App\Core\Router\Router;
use App\Core\Container\Resolver;
use App\Core\Kernel;

$container = ServiceContainer::getInstance();

$request = Request::createFormGlobals();
$container->set(Request::class, $request);

$router = new Router();
$container->set(Router::class, $router);

$resolver = new Resolver();
$container->set(Resolver::class, $resolver);

$kernel = new Kernel($router, $resolver);
$response = $kernel->handle($request);
$response->send();
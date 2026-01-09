<?php

namespace App\Core\Router;

class Router
{
    private array $routes = [];

    public function add($method, $path, $controller, $action, array $middlewares)
    {
        $this->routes[] = (object)[
            'method' => strtoupper($method),
            'path' => trim($path, '/'),
            'controller' => $controller,
            'action' => $action,
            'middlewares' => $middlewares
        ];
    }

    public function getRoutes()
    {
        return $this->routes;
    }
}

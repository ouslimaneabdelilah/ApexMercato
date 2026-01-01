<?php

namespace App\Core\Router;

use App\Core\Container\Resolver;

class Dispatcher
{
    public function __construct(private Router $router,private Resolver $resolver)
    {    }
    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = trim($path, '/');

        foreach ($this->router->getRoutes() as $route) {
            $pattern = preg_replace('/\{[^\}]+\}/', '([^/]+)', $route->path);
            $pattern = "#^" . $pattern . "$#";

            if ($route->method === $method && preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                $controller = $this->resolver->autocreation($route->controller);
                $action = $route->action;

                return call_user_func_array([$controller, $action], $matches);
            }
        }

        http_response_code(404);
        echo "404 - Page not found a chef!";
    }
}

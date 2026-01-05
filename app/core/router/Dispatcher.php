<?php

namespace App\Core\Router;

use App\Core\Container\Resolver;
use App\Core\Http\Exception\Request;
use App\Core\Http\Exception\Response;

class Dispatcher
{
    public function __construct(private Router $router,private Resolver $resolver)
    {    }
    public function run(Request $request)
    {
        $method = $request->getMethod();
        $path = $request->getPath();
        $path = trim($path, '/');

        foreach ($this->router->getRoutes() as $route) {
            $pattern = preg_replace('/\{[^\}]+\}/', '([^/]+)', $route->path);
            $pattern = "#^" . $pattern . "$#";

            if ($route->method === $method && preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                $controller = $this->resolver->autocreation($route->controller);
                $action = $route->action;

                $response =  call_user_func_array([$controller, $action], $matches);
                if($response instanceof Response){
                    return $response;
                }
                return Response::json($response ?? []) ;
            }
        }
        return Response::json(['error' => '404 - Page not found !'], 404);
    }
}

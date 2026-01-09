<?php

namespace App\Core\Router;

use App\Core\Router\Attributes\Route;
use ReflectionClass;

class RouteScanner
{
    public function __construct(private Router $router) {}
    public function scan($controller)
    {
        $filesControllers = glob($controller . '/*.php');
        foreach ($filesControllers as $files) {
            $className = "App\\Controllers\\" . basename($files, '.php');
            if(class_exists($className)){
                $reflector = new ReflectionClass($className);
                foreach($reflector->getMethods() as $method){
                    $attributes = $method->getAttributes(Route::class);
                    foreach($attributes as $attribute){
                        $route = $attribute->newInstance();
                        $this->router->add($route->method,$route->path,$className,$method->getName(),$route->middlewares);
                    }
                }
            }
        }
    }
}

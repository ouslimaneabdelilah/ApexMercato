<?php
namespace App\Core;

use App\Core\Http\Exception\Request;
use App\Core\Http\Exception\Response;
use App\Core\Router\Router;
use App\Core\Router\Dispatcher;
use App\Core\Router\RouteScanner;
use App\Core\Container\Resolver;

class Kernel
{
    private Router $router;
    private Resolver $resolver;

    public function __construct()
    {
        $this->resolver = new Resolver();
        $this->router = new Router();
        $scanner = new RouteScanner($this->router);
        $scanner->scan(__DIR__ . '/../Controllers');
    }

    public function handle(Request $request): Response
    {
        
        $dispatcher = new Dispatcher($this->router, $this->resolver);  
        return $dispatcher->run($request);
    }
}
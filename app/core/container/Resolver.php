<?php

namespace App\Core\Container;

use ReflectionClass;

class Resolver
{
    public function autocreation($className)
    {
        $reflector = new ReflectionClass($className);
        $constructor = $reflector->getConstructor();

        if (is_null($constructor)) {
            return new $className();
        }

        $parameters = $constructor->getParameters();
        $dependencies = [];
        foreach ($parameters as $parameter) {
            $dependencyType = $parameter->getType();
            if ($dependencyType && !$dependencyType->isBuiltin()) {
                $dependencies[] = $this->resolveClass($dependencyType->getName());
            }
        }
        return $reflector->newInstanceArgs($dependencies);
    }

    private function resolveClass($className)
    {
        $container = ServiceContainer::getInstance();
        if ($container->has($className)) {
            return $container->get($className);
        }
        return $this->autocreation($className);
    }
}

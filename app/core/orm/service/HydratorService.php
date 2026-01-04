<?php

namespace App\Core\Service;

use ReflectionClass;

class HydratorService
{
    public function hydrate(object $object, array $data)
    {
        $refelction = new ReflectionClass($object);
        foreach ($data as $key => $value) {
            $methodeName = "set". str_replace(" ","",ucwords(str_replace("_","",$key)));
            if($refelction->hasMethod($methodeName)){
                $object->$methodeName($object);
            }
        }
        return $object;
    }
}

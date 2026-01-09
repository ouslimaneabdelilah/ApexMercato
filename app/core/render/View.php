<?php
namespace App\Core\Render;

class View {
    public static function render(string $path, array $options = []){
        extract($options);
        $content = __DIR__ . "/../../../src/views/" . $path . ".php";
        if($path === "auth/login"){
            require_once $content;
        }else{

            require_once __DIR__ . "/../../../src/views/layouts/admin.php";
        }
    }
}
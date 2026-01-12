<?php
namespace App\Core\Render;

class View {
    public static function render(string $path, array $options = []){
        extract($options);
        $content = __DIR__ . "/../../../src/views/" . $path . ".php";
        
        if($path === "auth/login"){
            require_once $content;
        } elseif (str_starts_with($path, 'journalist/')) {
            require_once __DIR__ . "/../../../src/views/layouts/journalist.php";
        } elseif (str_starts_with($path, 'public/') || $path === 'home/index') {
             
             require_once __DIR__ . "/../../../src/views/layouts/public.php";
        } else {
            require_once __DIR__ . "/../../../src/views/layouts/admin.php";
        }
    }
}
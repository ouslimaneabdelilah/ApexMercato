<?php
namespace App\Core\Http\Middleware;

use App\Core\Http\Exception\Response;
use App\Core\Http\Exception\Request;

class AuthMiddleware implements MiddlewareInterface {
    public function handle(Request $request):void{
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            Response::json(['error' => '401 Unauthorized Fin awa ghadi'], 401)->send();
            exit; 
        }
    }
}
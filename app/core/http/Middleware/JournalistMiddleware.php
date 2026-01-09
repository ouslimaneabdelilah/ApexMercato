<?php
namespace App\Core\Http\Middleware;

use App\Core\Http\Exception\Request;
use App\Core\Http\Exception\Response;

class JournalistMiddleware implements MiddlewareInterface {
    public function handle(Request $request): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if ($_SESSION['role'] !== 'Journalist') {
            Response::json(['error' => '403 Forbidden - Journalist Access Required'], 403)->send();
            exit;
        }
    }
}
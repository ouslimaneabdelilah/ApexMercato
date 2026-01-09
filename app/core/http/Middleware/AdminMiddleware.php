<?php
namespace App\Core\Http\Middleware;

use App\Core\Http\Exception\Request;
use App\Core\Http\Exception\Response;

class AdminMiddleware implements MiddlewareInterface {
    public function handle(Request $request): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if ($_SESSION['role'] !== 'Admin') {
            Response::json(['error' => '403 Admin only'], 403)->send();
            exit;
        }
    }
}
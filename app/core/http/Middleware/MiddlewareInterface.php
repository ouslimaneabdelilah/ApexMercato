<?php
namespace App\Core\Http\Middleware;

use App\Core\Http\Exception\Request;

interface MiddlewareInterface {
    public function handle(Request $request): void;
}
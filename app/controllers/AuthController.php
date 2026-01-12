<?php
namespace App\Controllers;

use App\Core\Http\Exception\Request;
use App\Services\AuthService;
use App\Core\Router\Attributes\Route;
use App\Core\Render\View;

class AuthController {
    private $authService;

    public function __construct(AuthService $authService) {
        $this->authService = $authService;
    }

    #[Route('/login', 'GET')]
    public function showLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['role'])) {
            if ($_SESSION['role'] === 'Admin') {
                header("Location: /admin/dashboard");
                exit;
            }
            if ($_SESSION['role'] === 'Journalist') {
                header("Location: /journalist/dashboard");
                exit;
            }
        }
        
        View::render("auth/login");
    }

    #[Route('/auth/login', 'POST')]
    public function login(Request $request) {
        $email = $request->input('email');
        $password = $request->input('password');
        $role = $this->authService->login($email, $password);
        if ($role === 'Admin') {
            header("Location: /admin/dashboard");
            exit;
        } 
        
        if ($role === 'Journalist') {
            header("Location: /journalist/dashboard");
            exit;
        }

        header("Location: /login");
        exit;
    }

    #[Route('/logout', 'GET')]
    public function logout() {
        $this->authService->logout();
        header("Location: /login");
        exit;
    }
}
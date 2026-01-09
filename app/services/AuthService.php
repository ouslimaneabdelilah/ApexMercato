<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    private $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function login($email, $password)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Email et mot de passe requis.";
            return false;
        }

        $user = $this->userRepo->findByEmail($email);
        if ($user && $password === $user->getPassword()) {
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['username'] = $user->getName();
            $_SESSION['role'] = $user->getRole();
            return $_SESSION['role'];
        }

        $_SESSION['error'] = "Email ou mot de passe incorrect.";
        return false;
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
    }
}

<?php

namespace App\Controllers;

use App\Core\Http\Exception\Request;
use App\Core\Router\Attributes\Route;
use App\Repositories\UserRepository;
use App\Core\Render\View;

class UserController
{

    public function __construct(private UserRepository $userRepo) {}

    #[Route('/admin/users', 'GET')]
    public function index()
    {
        $users = $this->userRepo->findAllUsers();
        View::render("admin/users/index", ['users' => $users]);
    }

    #[Route('/profile', 'GET')]
    public function profile()
    {
        $user = $this->userRepo->findById($_SESSION['user_id']);
        View::render("user/profile", ['user' => $user]);
    }

    #[Route('/admin/users/delete/{id}', 'POST')]
    public function delete(int $id)
    {
        if ($this->userRepo->deleteUser($id)) {
            $_SESSION['success'] = "Utilisateur supprimé avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression.";
        }
        header("Location: /admin/users");
        exit;
    }
}

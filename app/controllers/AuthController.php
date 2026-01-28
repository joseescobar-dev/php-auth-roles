<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public function login()
    {
        $userModel = new User();
        $user = $userModel->findByEmail($_POST['email']);

        if (!$user || !password_verify($_POST['password'], $user['password'])) {
            die('Credenciales incorrectas');
        }

        session_start();
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role']
        ];

        header('Location: /dashboard');
    }

    public function register()
    {
        $userModel = new User();

        $userModel->create([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        header('Location: /login');
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header('Location: /login');
    }
}

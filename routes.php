<?php

require_once __DIR__ . '/app/controllers/AuthController.php';

$auth = new AuthController();

switch ($_SERVER['REQUEST_URI']) {
    case '/login':
        require __DIR__ . '/app/views/auth/login.php';
        break;

    case '/register':
        require __DIR__ . '/app/views/auth/register.php';
        break;

    case '/login-post':
        $auth->login();
        break;

    case '/register-post':
        $auth->register();
        break;

    case '/logout':
        $auth->logout();
        break;

    case '/dashboard':
        require __DIR__ . '/app/middleware/auth.php';
        require __DIR__ . '/app/views/auth/dashboard.php';
        break;

    default:
        echo "404";
}

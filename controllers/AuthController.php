<?php

class AuthController
{
    // ----------------------------------------------------------
    // Show login form or handle POST
    // ----------------------------------------------------------
    public function login(): void
    {
        // Already logged in — redirect to dashboard
        if (!empty($_SESSION['user_id'])) {
            header('Location: index.php?action=dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                $error = 'Please fill in all fields.';
            } else {
                $user = (new User())->login($username, $password);
                if ($user) {
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header('Location: index.php?action=dashboard');
                    exit;
                }
                $error = 'Invalid username or password.';
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    // ----------------------------------------------------------
    // Logout
    // ----------------------------------------------------------
    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}

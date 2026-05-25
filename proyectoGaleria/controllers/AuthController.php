<?php
session_start();
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin() {
        include __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $remember = isset($_POST['remember']);

            $user = $this->userModel->findByUsername($username);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($remember) {
                    // Cookie por 7 días
                    setcookie('user_id', $user['id'], time() + 86400 * 7, '/');
                    setcookie('username', $user['username'], time() + 86400 * 7, '/');
                }
                header('Location: index.php?action=gallery');
                exit();
            } else {
                $_SESSION['error'] = "Usuario o contraseña incorrectos.";
                header('Location: index.php?action=login');
                exit();
            }
        }
    }

    public function showRegister() {
        include __DIR__ . '/../views/auth/register.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            if ($password !== $confirm) {
                $_SESSION['error'] = "Las contraseñas no coinciden.";
                header('Location: index.php?action=register');
                exit();
            }
            if (strlen($username) < 3 || strlen($password) < 4) {
                $_SESSION['error'] = "Usuario mínimo 3 caracteres, contraseña mínimo 4.";
                header('Location: index.php?action=register');
                exit();
            }
            if ($this->userModel->userExists($username)) {
                $_SESSION['error'] = "El usuario ya existe.";
                header('Location: index.php?action=register');
                exit();
            }

            if ($this->userModel->create($username, $password, 'user')) {
                $_SESSION['success'] = "Registro exitoso. Ahora inicia sesión.";
                header('Location: index.php?action=login');
            } else {
                $_SESSION['error'] = "Error al registrar. Intente de nuevo.";
                header('Location: index.php?action=register');
            }
            exit();
        }
    }

    public function logout() {
        $_SESSION = array();
        session_destroy();
        setcookie('user_id', '', time() - 3600, '/');
        setcookie('username', '', time() - 3600, '/');
        header('Location: index.php?action=login');
        exit();
    }
}
?>
<?php
session_start();

// Autoload simple (podría mejorarse con spl_autoload_register)
require_once 'config/database.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Rutas públicas
if ($action === 'login') {
    require_once 'controllers/AuthController.php';
    $auth = new AuthController();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $auth->login();
    } else {
        $auth->showLogin();
    }
} elseif ($action === 'register') {
    require_once 'controllers/AuthController.php';
    $auth = new AuthController();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $auth->register();
    } else {
        $auth->showRegister();
    }
} elseif ($action === 'logout') {
    require_once 'controllers/AuthController.php';
    $auth = new AuthController();
    $auth->logout();
} 
// Rutas protegidas (sesión activa)
elseif ($action === 'gallery') {
    require_once 'controllers/ImageController.php';
    $ctrl = new ImageController();
    if (isset($_GET['delete'])) {
        $ctrl->delete();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
        $ctrl->upload();
    } else {
        $ctrl->index();
    }
} 
// Panel de administración
elseif ($action === 'admin_users') {
    require_once 'controllers/AdminController.php';
    $admin = new AdminController();
    if (isset($_GET['delete_user'])) {
        $admin->deleteUser();
    } else {
        $admin->users();
    }
} elseif ($action === 'admin_user_images') {
    require_once 'controllers/AdminController.php';
    $admin = new AdminController();
    if (isset($_GET['delete_image'])) {
        $admin->deleteImageAdmin();
    } else {
        $admin->userImages();
    }
} else {
    header('Location: index.php?action=login');
    exit();
}
?>
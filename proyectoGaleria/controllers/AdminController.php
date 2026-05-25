<?php
session_start();
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Image.php';

class AdminController {
    private $userModel;
    private $imageModel;

    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?action=login');
            exit();
        }
        $this->userModel = new User();
        $this->imageModel = new Image();
    }

    public function users() {
        $users = $this->userModel->getAllUsers();
        include __DIR__ . '/../views/admin/users.php';
    }

    public function userImages() {
        if (isset($_GET['user_id'])) {
            $userId = (int)$_GET['user_id'];
            $user = $this->userModel->findByUsername(''); // No óptimo, mejor crear getUserById
            // Consulta directa por id
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if (!$user) {
                $_SESSION['error'] = "Usuario no encontrado.";
                header('Location: index.php?action=admin_users');
                exit();
            }
            $images = $this->imageModel->getImagesByUser($userId);
            include __DIR__ . '/../views/admin/user_images.php';
        } else {
            header('Location: index.php?action=admin_users');
            exit();
        }
    }

    public function deleteUser() {
        if (isset($_GET['user_id'])) {
            $userId = (int)$_GET['user_id'];
            // No permitir borrar al propio admin
            if ($userId == $_SESSION['user_id']) {
                $_SESSION['error'] = "No puedes eliminarte a ti mismo.";
                header('Location: index.php?action=admin_users');
                exit();
            }
            // Eliminar todas las imágenes físicas del usuario
            $images = $this->imageModel->getImagesByUser($userId);
            foreach ($images as $img) {
                $filePath = __DIR__ . '/../' . $img['file_path'];
                if (file_exists($filePath)) unlink($filePath);
            }
            $this->imageModel->deleteAllImagesOfUser($userId);
            $this->userModel->deleteUser($userId);
            $_SESSION['success'] = "Usuario eliminado completamente.";
            header('Location: index.php?action=admin_users');
            exit();
        }
    }

    public function deleteImageAdmin() {
        if (isset($_GET['image_id']) && isset($_GET['user_id'])) {
            $imageId = (int)$_GET['image_id'];
            $userId = (int)$_GET['user_id'];
            $image = $this->imageModel->getImageById($imageId);
            if ($image) {
                $filePath = __DIR__ . '/../' . $image['file_path'];
                if (file_exists($filePath)) unlink($filePath);
                $this->imageModel->deleteImage($imageId);
                $_SESSION['success'] = "Imagen eliminada por el administrador.";
            }
            header("Location: index.php?action=admin_user_images&user_id=$userId");
            exit();
        }
    }
}
?>
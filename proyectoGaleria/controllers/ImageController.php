<?php
session_start();
require_once __DIR__ . '/../models/Image.php';

class ImageController {
    private $imageModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }
        $this->imageModel = new Image();
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $images = $this->imageModel->getImagesByUser($userId);
        include __DIR__ . '/../views/gallery/index.php';
    }

    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
            $userId = $_SESSION['user_id'];
            $file = $_FILES['image'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5 MB

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['error'] = "Error al subir el archivo.";
                header('Location: index.php?action=gallery');
                exit();
            }
            if (!in_array($file['type'], $allowedTypes)) {
                $_SESSION['error'] = "Tipo de archivo no permitido. Solo imágenes (JPEG, PNG, GIF, WEBP).";
                header('Location: index.php?action=gallery');
                exit();
            }
            if ($file['size'] > $maxSize) {
                $_SESSION['error'] = "El archivo excede los 5 MB.";
                header('Location: index.php?action=gallery');
                exit();
            }

            // Crear directorio del usuario si no existe
            $userDir = __DIR__ . "/../uploads/user_{$userId}/";
            if (!is_dir($userDir)) {
                mkdir($userDir, 0755, true);
            }

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $uniqueName = uniqid() . '.' . $extension;
            $destination = $userDir . $uniqueName;
            $relativePath = "uploads/user_{$userId}/" . $uniqueName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $this->imageModel->addImage($userId, $uniqueName, $file['name'], $relativePath, $file['size'], $file['type']);
                $_SESSION['success'] = "Imagen subida correctamente.";
            } else {
                $_SESSION['error'] = "Error al guardar la imagen.";
            }
            header('Location: index.php?action=gallery');
            exit();
        }
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $imageId = (int)$_GET['id'];
            $userId = $_SESSION['user_id'];
            $image = $this->imageModel->getImageById($imageId);
            if ($image && $image['user_id'] == $userId) {
                // Eliminar archivo físico
                $filePath = __DIR__ . '/../' . $image['file_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $this->imageModel->deleteImage($imageId, $userId);
                $_SESSION['success'] = "Imagen eliminada.";
            } else {
                $_SESSION['error'] = "No tienes permiso para eliminar esta imagen.";
            }
            header('Location: index.php?action=gallery');
            exit();
        }
    }
}
?>
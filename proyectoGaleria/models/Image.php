<?php
require_once __DIR__ . '/../config/database.php';

class Image {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function addImage($userId, $filename, $originalName, $filePath, $fileSize, $mimeType) {
        $stmt = $this->db->prepare("INSERT INTO images (user_id, filename, original_name, file_path, file_size, mime_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssis", $userId, $filename, $originalName, $filePath, $fileSize, $mimeType);
        return $stmt->execute();
    }

    public function getImagesByUser($userId) {
        $stmt = $this->db->prepare("SELECT * FROM images WHERE user_id = ? ORDER BY uploaded_at DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getImageById($id) {
        $stmt = $this->db->prepare("SELECT * FROM images WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function deleteImage($imageId, $userId = null) {
        // Si se pasa userId, verificar propiedad (seguridad adicional)
        if ($userId) {
            $stmt = $this->db->prepare("DELETE FROM images WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $imageId, $userId);
        } else {
            $stmt = $this->db->prepare("DELETE FROM images WHERE id = ?");
            $stmt->bind_param("i", $imageId);
        }
        return $stmt->execute();
    }

    public function deleteAllImagesOfUser($userId) {
        $stmt = $this->db->prepare("DELETE FROM images WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }
}
?>
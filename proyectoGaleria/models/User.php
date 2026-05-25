<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($username, $password, $role = 'user') {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashed, $role);
        return $stmt->execute();
    }

    public function getAllUsers() {
        $result = $this->db->query("SELECT id, username, role, created_at FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function deleteUser($userId) {
        // Primero eliminar las imágenes del disco (se hará desde el controlador)
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }

    public function userExists($username, $excludeId = null) {
        $sql = "SELECT id FROM users WHERE username = ?";
        if ($excludeId) {
            $sql .= " AND id != ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("si", $username, $excludeId);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("s", $username);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
}
?>
<?php
require_once __DIR__ . '/../config/database.php';

class AdminModel {
    private $db;
    public $id_admin;
    public $username;
    public $password;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Ambil admin berdasarkan username (buat login nanti)
    public function getByUsername($username) {
        $sql = "SELECT * FROM admin WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }
}
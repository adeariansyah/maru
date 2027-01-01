<?php
require_once __DIR__ . '/../config/database.php';

class RuanganModel {
    private $db;
    public $id_ruangan;
    public $kode_ruangan;
    public $nama_ruangan;
    public $status;
    public $deleted_at;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Ambil semua ruangan yang belum dihapus
    public function getAll() {
        $sql = "SELECT * FROM ruangan WHERE deleted_at IS NULL";
        return $this->db->query($sql)->fetchAll();
    }

    // Ambil satu ruangan berdasarkan ID
    public function getById($id) {
        $sql = "SELECT * FROM ruangan WHERE id_ruangan = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Tambah ruangan baru
    public function create($data) {
        $sql = "INSERT INTO ruangan (kode_ruangan, nama_ruangan, status) 
                VALUES (:kode, :nama, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':kode'   => $data['kode_ruangan'],
            ':nama'   => $data['nama_ruangan'],
            ':status' => $data['status']
        ]);
    }

    // Ubah ruangan
    public function update($id, $data) {
        $sql = "UPDATE ruangan 
                SET kode_ruangan = :kode, nama_ruangan = :nama, status = :status 
                WHERE id_ruangan = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':kode'   => $data['kode_ruangan'],
            ':nama'   => $data['nama_ruangan'],
            ':status' => $data['status'],
            ':id'     => $id
        ]);
    }

    // Soft delete: cuma isi deleted_at
    public function softDelete($id) {
        $sql = "UPDATE ruangan SET deleted_at = NOW() WHERE id_ruangan = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
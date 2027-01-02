<?php
require_once __DIR__ . '/../config/database.php';

class PeminjamanModel {
    private $db;
    public $id_peminjaman;
    public $id_ruangan;
    public $id_admin;
    public $nama_peminjam;
    public $kegiatan;
    public $tanggal_pinjam;
    public $jam_mulai;
    public $jam_selesai;
    public $link_surat;
    public $status;
    public $created_at;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Ambil semua peminjaman (JOIN nama ruangan biar tampilannya enak)
    public function getAll() {
        $sql = "SELECT p.*, r.nama_ruangan, r.kode_ruangan 
                FROM peminjaman p
                JOIN ruangan r ON p.id_ruangan = r.id_ruangan
                ORDER BY p.tanggal_pinjam DESC, p.jam_mulai ASC";
        return $this->db->query($sql)->fetchAll();
    }

    // Ambil satu peminjaman berdasarkan ID
    public function getById($id) {
        $sql = "SELECT p.*, r.nama_ruangan, r.kode_ruangan 
                FROM peminjaman p
                JOIN ruangan r ON p.id_ruangan = r.id_ruangan
                WHERE p.id_peminjaman = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Tambah peminjaman baru
    public function create($data) {
        $sql = "INSERT INTO peminjaman 
                (id_ruangan, id_admin, nama_peminjam, kegiatan, tanggal_pinjam, 
                 jam_mulai, jam_selesai, link_surat, status)
                VALUES 
                (:id_ruangan, :id_admin, :nama_peminjam, :kegiatan, :tanggal_pinjam, 
                 :jam_mulai, :jam_selesai, :link_surat, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_ruangan'    => $data['id_ruangan'],
            ':id_admin'      => $data['id_admin'],
            ':nama_peminjam' => $data['nama_peminjam'],
            ':kegiatan'      => $data['kegiatan'],
            ':tanggal_pinjam'=> $data['tanggal_pinjam'],
            ':jam_mulai'     => $data['jam_mulai'],
            ':jam_selesai'   => $data['jam_selesai'],
            ':link_surat'    => $data['link_surat'],
            ':status'        => $data['status'] ?? 'aktif'
        ]);
    }

    // Ubah peminjaman
    public function update($id, $data) {
        $sql = "UPDATE peminjaman SET 
                id_ruangan = :id_ruangan,
                nama_peminjam = :nama_peminjam,
                kegiatan = :kegiatan,
                tanggal_pinjam = :tanggal_pinjam,
                jam_mulai = :jam_mulai,
                jam_selesai = :jam_selesai,
                link_surat = :link_surat,
                status = :status
                WHERE id_peminjaman = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_ruangan'    => $data['id_ruangan'],
            ':nama_peminjam' => $data['nama_peminjam'],
            ':kegiatan'      => $data['kegiatan'],
            ':tanggal_pinjam'=> $data['tanggal_pinjam'],
            ':jam_mulai'     => $data['jam_mulai'],
            ':jam_selesai'   => $data['jam_selesai'],
            ':link_surat'    => $data['link_surat'],
            ':status'        => $data['status'],
            ':id'            => $id
        ]);
    }

    // Hapus peminjaman = ubah status jadi 'dibatalkan'
    // (sesuai kesepakatan: tabel peminjaman tidak pakai deleted_at)
    public function batalkan($id) {
        $sql = "UPDATE peminjaman SET status = 'dibatalkan' WHERE id_peminjaman = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // (Opsional, buat fitur tambahan cek jadwal bentrok)
    public function cekBentrok($id_ruangan, $tanggal, $jam_mulai, $jam_selesai, $exclude_id = null) {
        $sql = "SELECT * FROM peminjaman 
                WHERE id_ruangan = :id_ruangan 
                AND tanggal_pinjam = :tanggal 
                AND status = 'aktif'
                AND (jam_mulai < :jam_selesai AND jam_selesai > :jam_mulai)";
        $params = [
            ':id_ruangan'  => $id_ruangan,
            ':tanggal'     => $tanggal,
            ':jam_selesai' => $jam_selesai,
            ':jam_mulai'   => $jam_mulai
            ];
            if ($exclude_id !== null) {
                $sql .= " AND id_peminjaman != :exclude_id";
                $params[':exclude_id'] = $exclude_id;
                }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
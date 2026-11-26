<?php
/**
 * Model Kunjungan (Manajemen Kunjungan Pasien)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../core/Database.php';

class Kunjungan {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM kunjungan");
        return (int) $stmt->fetchColumn();
    }

    public function countByStatus(string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM kunjungan WHERE status = :status");
        $stmt->execute(['status' => $status]);
        return (int) $stmt->fetchColumn();
    }

    public function getAllWithPasien(): array {
        $stmt = $this->db->query("
            SELECT k.*, p.nama AS nama_pasien, p.no_rm, p.jenis_kelamin, u.nama AS nama_admin 
            FROM kunjungan k 
            JOIN pasien p ON k.pasien_id = p.id 
            JOIN users u ON k.created_by = u.id 
            ORDER BY k.tanggal_kunjungan DESC
        ");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT k.*, p.nama AS nama_pasien, p.no_rm, p.nik, p.jenis_kelamin, p.alamat, p.no_hp, u.nama AS nama_admin 
            FROM kunjungan k 
            JOIN pasien p ON k.pasien_id = p.id 
            JOIN users u ON k.created_by = u.id 
            WHERE k.id = :id 
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO kunjungan (pasien_id, tanggal_kunjungan, keluhan_awal, status, created_by, created_at) 
            VALUES (:pasien_id, :tanggal_kunjungan, :keluhan_awal, 'menunggu', :created_by, NOW())
        ");
        return $stmt->execute([
            'pasien_id' => $data['pasien_id'],
            'tanggal_kunjungan' => $data['tanggal_kunjungan'],
            'keluhan_awal' => $data['keluhan_awal'] !== '' ? $data['keluhan_awal'] : null,
            'created_by' => $data['created_by']
        ]);
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE kunjungan SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function getLatest(int $limit = 5): array {
        $stmt = $this->db->prepare("
            SELECT k.*, p.nama AS nama_pasien, p.no_rm 
            FROM kunjungan k 
            JOIN pasien p ON k.pasien_id = p.id 
            ORDER BY k.tanggal_kunjungan DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getWaitingList(): array {
        $stmt = $this->db->query("
            SELECT k.*, p.nama AS nama_pasien, p.no_rm, p.jenis_kelamin, p.alamat, p.no_hp 
            FROM kunjungan k 
            JOIN pasien p ON k.pasien_id = p.id 
            WHERE k.status = 'menunggu' 
            ORDER BY k.tanggal_kunjungan ASC
        ");
        return $stmt->fetchAll();
    }
}

<?php
/**
 * Model Dokter (Part 1: Basic & Queries)
 */

require_once __DIR__ . '/../core/Database.php';

class DokterPart1 {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM dokter");
        return (int) $stmt->fetchColumn();
    }

    public function getAll(): array {
        $stmt = $this->db->query("
            SELECT d.*, u.id AS user_id, u.username, u.status AS user_status 
            FROM dokter d 
            LEFT JOIN users u ON d.id = u.dokter_id 
            ORDER BY d.nama_dokter ASC
        ");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT d.*, u.id AS user_id, u.username, u.status AS user_status 
            FROM dokter d 
            LEFT JOIN users u ON d.id = u.dokter_id 
            WHERE d.id = :id 
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function getRiwayatPemeriksaan(int $dokterId): array {
        $stmt = $this->db->prepare("
            SELECT rm.*, p.nama AS nama_pasien, p.no_rm 
            FROM rekam_medis rm 
            JOIN pasien p ON rm.pasien_id = p.id 
            WHERE rm.dokter_id = :dokter_id 
            ORDER BY rm.created_at DESC
        ");
        $stmt->execute(['dokter_id' => $dokterId]);
        return $stmt->fetchAll();
    }
}

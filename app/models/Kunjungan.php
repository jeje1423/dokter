<?php
/**
 * Model Kunjungan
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
            SELECT k.*, p.nama AS nama_pasien, p.no_rm, p.jenis_kelamin 
            FROM kunjungan k 
            JOIN pasien p ON k.pasien_id = p.id 
            WHERE k.status = 'menunggu' 
            ORDER BY k.tanggal_kunjungan ASC
        ");
        return $stmt->fetchAll();
    }
}

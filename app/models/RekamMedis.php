<?php
/**
 * Model Rekam Medis
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../core/Database.php';

class RekamMedis {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM rekam_medis");
        return (int) $stmt->fetchColumn();
    }

    public function countByDokter(int $dokterId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM rekam_medis WHERE dokter_id = :dokter_id");
        $stmt->execute(['dokter_id' => $dokterId]);
        return (int) $stmt->fetchColumn();
    }

    public function getLatestByDokter(int $dokterId, int $limit = 5): array {
        $stmt = $this->db->prepare("
            SELECT rm.*, p.nama AS nama_pasien, p.no_rm, d.nama_dokter 
            FROM rekam_medis rm 
            JOIN pasien p ON rm.pasien_id = p.id 
            JOIN dokter d ON rm.dokter_id = d.id 
            WHERE rm.dokter_id = :dokter_id 
            ORDER BY rm.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':dokter_id', $dokterId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

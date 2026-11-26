<?php
/**
 * Model Dokter
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../core/Database.php';

class Dokter {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM dokter WHERE status = 'aktif'");
        return (int) $stmt->fetchColumn();
    }
}

<?php
/**
 * Model Tindakan (Master Tindakan Gigi)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../core/Database.php';

class Tindakan {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllActive(): array {
        $stmt = $this->db->query("SELECT * FROM tindakan WHERE status = 'aktif' ORDER BY nama_tindakan ASC");
        return $stmt->fetchAll();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM tindakan ORDER BY nama_tindakan ASC");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM tindakan WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO tindakan (nama_tindakan, keterangan, status, created_at)
            VALUES (:nama_tindakan, :keterangan, :status, NOW())
        ");
        return $stmt->execute([
            'nama_tindakan' => $data['nama_tindakan'],
            'keterangan' => $data['keterangan'] !== '' ? $data['keterangan'] : null,
            'status' => $data['status']
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE tindakan
            SET nama_tindakan = :nama_tindakan, keterangan = :keterangan, status = :status
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'nama_tindakan' => $data['nama_tindakan'],
            'keterangan' => $data['keterangan'] !== '' ? $data['keterangan'] : null,
            'status' => $data['status']
        ]);
    }
}

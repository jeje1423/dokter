<?php
/**
 * Model Dokter (Manajemen Data Dokter & Akun Pengguna)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../core/Database.php';

class Dokter {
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

    public function createWithUser(array $d, array $u): bool {
        try {
            $this->db->beginTransaction();

            $stmt1 = $this->db->prepare("
                INSERT INTO dokter (nama_dokter, no_hp, spesialisasi, status, created_at) 
                VALUES (:nama_dokter, :no_hp, :spesialisasi, :status, NOW())
            ");
            $stmt1->execute([
                'nama_dokter' => $d['nama_dokter'],
                'no_hp' => $d['no_hp'] !== '' ? $d['no_hp'] : null,
                'spesialisasi' => $d['spesialisasi'] !== '' ? $d['spesialisasi'] : 'Dokter Gigi',
                'status' => $d['status']
            ]);
            $dokterId = (int) $this->db->lastInsertId();

            $stmt2 = $this->db->prepare("
                INSERT INTO users (dokter_id, nama, username, password, role, status, created_at) 
                VALUES (:dokter_id, :nama, :username, :password, 'dokter', :status, NOW())
            ");
            $stmt2->execute([
                'dokter_id' => $dokterId,
                'nama' => $d['nama_dokter'],
                'username' => $u['username'],
                'password' => $u['password'],
                'status' => $d['status']
            ]);

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Error createWithUser: " . $e->getMessage());
            return false;
        }
    }

    public function updateWithUser(int $id, array $d, ?array $u = null): bool {
        try {
            $this->db->beginTransaction();

            $stmt1 = $this->db->prepare("
                UPDATE dokter 
                SET nama_dokter = :nama_dokter, no_hp = :no_hp, spesialisasi = :spesialisasi, status = :status 
                WHERE id = :id
            ");
            $stmt1->execute([
                'id' => $id,
                'nama_dokter' => $d['nama_dokter'],
                'no_hp' => $d['no_hp'] !== '' ? $d['no_hp'] : null,
                'spesialisasi' => $d['spesialisasi'] !== '' ? $d['spesialisasi'] : 'Dokter Gigi',
                'status' => $d['status']
            ]);

            if ($u !== null) {
                if (!empty($u['password'])) {
                    $stmt2 = $this->db->prepare("
                        UPDATE users 
                        SET nama = :nama, username = :username, password = :password, status = :status, updated_at = NOW() 
                        WHERE dokter_id = :dokter_id
                    ");
                    $stmt2->execute([
                        'dokter_id' => $id,
                        'nama' => $d['nama_dokter'],
                        'username' => $u['username'],
                        'password' => $u['password'],
                        'status' => $d['status']
                    ]);
                } else {
                    $stmt2 = $this->db->prepare("
                        UPDATE users 
                        SET nama = :nama, username = :username, status = :status, updated_at = NOW() 
                        WHERE dokter_id = :dokter_id
                    ");
                    $stmt2->execute([
                        'dokter_id' => $id,
                        'nama' => $d['nama_dokter'],
                        'username' => $u['username'],
                        'status' => $d['status']
                    ]);
                }
            } else {
                $stmt2 = $this->db->prepare("
                    UPDATE users 
                    SET status = :status, updated_at = NOW() 
                    WHERE dokter_id = :dokter_id
                ");
                $stmt2->execute([
                    'dokter_id' => $id,
                    'status' => $d['status']
                ]);
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Error updateWithUser: " . $e->getMessage());
            return false;
        }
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

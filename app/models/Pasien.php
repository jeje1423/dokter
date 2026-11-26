<?php
/**
 * Model Pasien (Extended untuk CRUD & Pencarian)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../core/Database.php';

class Pasien {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function countAll(string $search = ''): int {
        if (!empty($search)) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM pasien WHERE nama LIKE :search OR no_rm LIKE :search OR nik LIKE :search");
            $stmt->execute(['search' => "%{$search}%"]);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) FROM pasien");
        }
        return (int) $stmt->fetchColumn();
    }

    public function paginate(int $limit, int $offset, string $search = ''): array {
        if (!empty($search)) {
            $stmt = $this->db->prepare("
                SELECT * FROM pasien 
                WHERE nama LIKE :search OR no_rm LIKE :search OR nik LIKE :search 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':search', "%{$search}%", PDO::PARAM_STR);
        } else {
            $stmt = $this->db->prepare("
                SELECT * FROM pasien 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset
            ");
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM pasien WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function findByNoRM(string $no_rm): ?array {
        $stmt = $this->db->prepare("SELECT * FROM pasien WHERE no_rm = :no_rm LIMIT 1");
        $stmt->execute(['no_rm' => $no_rm]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO pasien (no_rm, nik, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_hp, created_at) 
            VALUES (:no_rm, :nik, :nama, :jenis_kelamin, :tempat_lahir, :tanggal_lahir, :alamat, :no_hp, NOW())
        ");
        return $stmt->execute([
            'no_rm' => $data['no_rm'],
            'nik' => $data['nik'] !== '' ? $data['nik'] : null,
            'nama' => $data['nama'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'tempat_lahir' => $data['tempat_lahir'] !== '' ? $data['tempat_lahir'] : null,
            'tanggal_lahir' => $data['tanggal_lahir'] !== '' ? $data['tanggal_lahir'] : null,
            'alamat' => $data['alamat'],
            'no_hp' => $data['no_hp'] !== '' ? $data['no_hp'] : null,
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE pasien 
            SET nik = :nik, nama = :nama, jenis_kelamin = :jenis_kelamin, 
                tempat_lahir = :tempat_lahir, tanggal_lahir = :tanggal_lahir, 
                alamat = :alamat, no_hp = :no_hp, updated_at = NOW() 
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'nik' => $data['nik'] !== '' ? $data['nik'] : null,
            'nama' => $data['nama'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'tempat_lahir' => $data['tempat_lahir'] !== '' ? $data['tempat_lahir'] : null,
            'tanggal_lahir' => $data['tanggal_lahir'] !== '' ? $data['tanggal_lahir'] : null,
            'alamat' => $data['alamat'],
            'no_hp' => $data['no_hp'] !== '' ? $data['no_hp'] : null,
        ]);
    }

    public function getKunjunganAndRekamMedis(int $pasienId): array {
        $stmt = $this->db->prepare("
            SELECT k.id AS kunjungan_id, k.tanggal_kunjungan, k.keluhan_awal, k.status AS status_kunjungan,
                   rm.id AS rekam_medis_id, rm.hasil_pemeriksaan, rm.diagnosis, rm.catatan_dokter, rm.created_at AS tanggal_rm,
                   d.nama_dokter 
            FROM kunjungan k 
            LEFT JOIN rekam_medis rm ON k.id = rm.kunjungan_id 
            LEFT JOIN dokter d ON rm.dokter_id = d.id 
            WHERE k.pasien_id = :pasien_id 
            ORDER BY k.tanggal_kunjungan DESC
        ");
        $stmt->execute(['pasien_id' => $pasienId]);
        return $stmt->fetchAll();
    }
}

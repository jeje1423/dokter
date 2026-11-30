<?php
/**
 * Model RekamMedis (Pemeriksaan Dokter & Detail Tindakan)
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

    public function findByKunjunganId(int $kunjunganId): ?array {
        $stmt = $this->db->prepare("
            SELECT rm.*, d.nama_dokter, p.nama AS nama_pasien, p.no_rm 
            FROM rekam_medis rm 
            JOIN dokter d ON rm.dokter_id = d.id 
            JOIN pasien p ON rm.pasien_id = p.id 
            WHERE rm.kunjungan_id = :kunjungan_id 
            LIMIT 1
        ");
        $stmt->execute(['kunjungan_id' => $kunjunganId]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function getDetailTindakan(int $rekamMedisId): array {
        $stmt = $this->db->prepare("
            SELECT dt.*, t.nama_tindakan, t.keterangan AS deskripsi_tindakan 
            FROM detail_tindakan dt 
            JOIN tindakan t ON dt.tindakan_id = t.id 
            WHERE dt.rekam_medis_id = :rekam_medis_id
        ");
        $stmt->execute(['rekam_medis_id' => $rekamMedisId]);
        return $stmt->fetchAll();
    }

    public function getPatientHistory(int $pasienId): array {
        $stmt = $this->db->prepare("
            SELECT rm.*, d.nama_dokter, k.tanggal_kunjungan, k.keluhan_awal 
            FROM rekam_medis rm 
            JOIN dokter d ON rm.dokter_id = d.id 
            JOIN kunjungan k ON rm.kunjungan_id = k.id 
            WHERE rm.pasien_id = :pasien_id 
            ORDER BY rm.created_at DESC
        ");
        $stmt->execute(['pasien_id' => $pasienId]);
        return $stmt->fetchAll();
    }

    public function createWithTransaction(array $rmData, array $tindakanIds): bool {
        try {
            $this->db->beginTransaction();

            $stmtRm = $this->db->prepare("
                INSERT INTO rekam_medis (kunjungan_id, pasien_id, dokter_id, riwayat_penyakit, hasil_pemeriksaan, diagnosis, catatan_dokter, created_at) 
                VALUES (:kunjungan_id, :pasien_id, :dokter_id, :riwayat_penyakit, :hasil_pemeriksaan, :diagnosis, :catatan_dokter, NOW())
            ");
            $stmtRm->execute([
                'kunjungan_id' => $rmData['kunjungan_id'],
                'pasien_id' => $rmData['pasien_id'],
                'dokter_id' => $rmData['dokter_id'],
                'riwayat_penyakit' => $rmData['riwayat_penyakit'] !== '' ? $rmData['riwayat_penyakit'] : null,
                'hasil_pemeriksaan' => $rmData['hasil_pemeriksaan'],
                'diagnosis' => $rmData['diagnosis'],
                'catatan_dokter' => $rmData['catatan_dokter'] !== '' ? $rmData['catatan_dokter'] : null
            ]);
            $rekamMedisId = (int) $this->db->lastInsertId();

            if (!empty($tindakanIds)) {
                $stmtDt = $this->db->prepare("
                    INSERT INTO detail_tindakan (rekam_medis_id, tindakan_id) 
                    VALUES (:rekam_medis_id, :tindakan_id)
                ");
                foreach ($tindakanIds as $tindakanId) {
                    $stmtDt->execute([
                        'rekam_medis_id' => $rekamMedisId,
                        'tindakan_id' => (int) $tindakanId
                    ]);
                }
            }

            $stmtKunjungan = $this->db->prepare("UPDATE kunjungan SET status = 'selesai' WHERE id = :id");
            $stmtKunjungan->execute(['id' => $rmData['kunjungan_id']]);

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Error createWithTransaction (RekamMedis): " . $e->getMessage());
            return false;
        }
    }

    public function getAllWithPasien(int $limit = 100): array {
        $stmt = $this->db->prepare("
            SELECT rm.*, p.nama AS nama_pasien, p.no_rm, d.nama_dokter 
            FROM rekam_medis rm 
            JOIN pasien p ON rm.pasien_id = p.id 
            JOIN dokter d ON rm.dokter_id = d.id 
            ORDER BY rm.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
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

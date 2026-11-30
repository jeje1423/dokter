<?php
/**
 * Model User
 * Klinik Gigi Dinda Dental Smile Jambi
 */

require_once __DIR__ . '/../core/Database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        return $user !== false ? $user : null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user !== false ? $user : null;
    }

    public function getAll(): array {
        $stmt = $this->db->query("
            SELECT u.*, d.nama_dokter
            FROM users u
            LEFT JOIN dokter d ON u.dokter_id = d.id
            ORDER BY u.id ASC
        ");
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO users (dokter_id, nama, username, password, role, status, created_at)
            VALUES (:dokter_id, :nama, :username, :password, :role, :status, NOW())
        ");
        return $stmt->execute([
            'dokter_id' => $data['dokter_id'],
            'nama' => $data['nama'],
            'username' => $data['username'],
            'password' => $data['password'],
            'role' => $data['role'],
            'status' => $data['status']
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE users SET dokter_id = :dokter_id, nama = :nama, username = :username, role = :role, status = :status, updated_at = NOW()";
        if (!empty($data['password'])) {
            $sql .= ", password = :password";
        }
        $sql .= " WHERE id = :id";

        $params = [
            'id' => $id,
            'dokter_id' => $data['dokter_id'],
            'nama' => $data['nama'],
            'username' => $data['username'],
            'role' => $data['role'],
            'status' => $data['status']
        ];
        if (!empty($data['password'])) {
            $params['password'] = $data['password'];
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}

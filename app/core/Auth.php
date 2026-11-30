<?php
/**
 * Kelas Auth (Manajemen Session & Login Status)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

class Auth {
    public static function init(): void {
        if (session_status() === PHP_SESSION_NONE) {
            $config = require __DIR__ . '/../config/app.php';
            $lifetime = (int)($config['session_lifetime'] ?? 7200);
            ini_set('session.cookie_httponly', '1');
            ini_set('session.use_strict_mode', '1');
            ini_set('session.gc_maxlifetime', (string)$lifetime);
            session_set_cookie_params([
                'lifetime' => $lifetime,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
            ]);
            session_start();
        }
    }

    public static function login(array $user): void {
        self::init();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; // 'admin' atau 'dokter'
        $_SESSION['dokter_id'] = $user['dokter_id'] ?? null;
    }

    public static function logout(): void {
        self::init();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function check(): bool {
        self::init();
        return isset($_SESSION['user_id']);
    }

    public static function user(): ?array {
        self::init();
        if (!self::check()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'nama' => $_SESSION['nama'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role'],
            'dokter_id' => $_SESSION['dokter_id'] ?? null
        ];
    }

    public static function role(): ?string {
        self::init();
        return $_SESSION['role'] ?? null;
    }

    public static function isAdmin(): bool {
        return self::role() === 'admin';
    }

    public static function isDokter(): bool {
        return self::role() === 'dokter';
    }
}

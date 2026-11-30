<?php
/**
 * Kelas Helper (Fungsi Bantuan Umum)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

class Helper {
    public static function url(string $path = ''): string {
        $config = require __DIR__ . '/../config/app.php';
        return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
    }

    public static function asset(string $path = ''): string {
        $config = require __DIR__ . '/../config/app.php';
        return rtrim($config['base_url'], '/') . '/assets/' . ltrim($path, '/');
    }

    public static function e(?string $string): string {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }

    public static function generateNoRM(): string {
        // Format: RM-YYMM-XXXX (Contoh: RM-2611-0001)
        return 'RM-' . date('ym') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
    }

    public static function formatDate(?string $date): string {
        if (!$date) return '-';
        return date('d-m-Y', strtotime($date));
    }

    public static function formatDateTime(?string $datetime): string {
        if (!$datetime) return '-';
        return date('d-m-Y H:i', strtotime($datetime));
    }

    public static function setFlash(string $key, string $message): void {
        Auth::init();
        $_SESSION['flash'][$key] = $message;
    }

    public static function getFlash(string $key): ?string {
        Auth::init();
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }

    public static function csrfToken(): string {
        Auth::init();
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool {
        Auth::init();
        return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

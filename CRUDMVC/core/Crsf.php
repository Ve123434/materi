<?php
/**
 * WEEK 7 - CSRF Protection
 * 
 * Class untuk generate dan verify CSRF token
 * Implementasi minimal 3 form seperti di soal
 */

class Csrf {
    
    /**
     * Generate CSRF token dan simpan di session
     */
    public static function generateToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token dari form POST
     * 
     * @return bool
     */
    public static function verifyToken($token) {
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        
        // Gunakan hash_equals untuk mencegah timing attack
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Generate HTML input hidden untuk CSRF token
     * 
     * @return string
     */
    public static function generateTokenField() {
        $token = self::generateToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
    
    /**
     * Verify token dari $_POST dan redirect jika gagal
     * Untuk digunakan di controller
     */
    public static function verifyOrFail($redirectUrl = 'index.php') {
        $token = $_POST['csrf_token'] ?? '';
        
        if (!self::verifyToken($token)) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Token keamanan tidak valid. Silakan coba lagi.'
            ];
            header("Location: $redirectUrl");
            exit();
        }
    }
}
?>
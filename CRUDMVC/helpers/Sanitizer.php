<?php
/**
 * WEEK 7 - HELPER CLASS: Sanitizer (6%)
 * 
 * Class untuk sanitize input user
 * Minimal 3 methods seperti di soal
 */

class Sanitizer {
    
    /**
     * 1. phoneValue() - Format +62-XXX-XXXX-XXXX
     * Mengubah format nomor telepon Indonesia
     */
    public static function phoneValue($phone) {
        // Hapus semua karakter non-digit
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Ganti 0 di awal dengan 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        
        // Format: +62-XXX-XXXX-XXXX
        if (strlen($phone) >= 10) {
            return '+' . substr($phone, 0, 2) . '-' . 
                   substr($phone, 2, 3) . '-' . 
                   substr($phone, 5, 4) . '-' . 
                   substr($phone, 9);
        }
        
        return $phone;
    }
    
    /**
     * 2. name() - Capitalize first letter, special chars
     * Sanitize nama: huruf kapital di awal kata, hapus special chars
     */
    public static function name($name) {
        // Hapus karakter selain huruf, spasi, dan tanda hubung
        $name = preg_replace('/[^a-zA-Z\s\-]/', '', $name);
        
        // Capitalize setiap kata
        $name = ucwords(strtolower(trim($name)));
        
        return $name;
    }
    
    /**
     * 3. alphanumeric() - Only letters & numbers
     * Hanya izinkan huruf dan angka
     */
    public static function alphanumeric($value) {
        return preg_replace('/[^a-zA-Z0-9]/', '', $value);
    }
}
?>
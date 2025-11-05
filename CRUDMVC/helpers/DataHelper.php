<?php
/**
 * WEEK 7 - HELPER CLASS: DateHelper (4%)
 * 
 * Class untuk manipulasi tanggal
 * Minimal 4 methods seperti di soal
 */

class DateHelper {
    
    /**
     * 1. format($date, $format) - Format tanggal
     * age($birthdate) - Hitung umur
     */
    public static function format($date, $format = 'd/m/Y') {
        if (empty($date)) return '';
        
        $timestamp = strtotime($date);
        if ($timestamp === false) return $date;
        
        return date($format, $timestamp);
    }
    
    /**
     * 2. age($birthdate) - Hitung umur dari tanggal lahir
     */
    public static function age($birthdate) {
        if (empty($birthdate)) return 0;
        
        $birth = new DateTime($birthdate);
        $today = new DateTime();
        $diff = $today->diff($birth);
        
        return $diff->y;
    }
    
    /**
     * 3. diffHuman($date) - Selisih waktu dalam format human-readable
     * Contoh: "2 hari yang lalu", "dalam 3 jam"
     */
    public static function diffHuman($date) {
        if (empty($date)) return '';
        
        $timestamp = strtotime($date);
        if ($timestamp === false) return $date;
        
        $now = time();
        $diff = $now - $timestamp;
        
        // Masa depan
        if ($diff < 0) {
            $diff = abs($diff);
            $suffix = 'lagi';
        } else {
            $suffix = 'yang lalu';
        }
        
        // Hitung interval
        if ($diff < 60) {
            return 'baru saja';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' menit ' . $suffix;
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam ' . $suffix;
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' hari ' . $suffix;
        } elseif ($diff < 31536000) {
            $months = floor($diff / 2592000);
            return $months . ' bulan ' . $suffix;
        } else {
            $years = floor($diff / 31536000);
            return $years . ' tahun ' . $suffix;
        }
    }
    
    /**
     * 4. toMysql($date) - Convert date to MySQL format (Y-m-d)
     */
    public static function toMysql($date, $inputFormat = 'd/m/Y') {
        if (empty($date)) return null;
        
        // Jika sudah format MySQL
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }
        
        $dateObj = DateTime::createFromFormat($inputFormat, $date);
        if ($dateObj === false) {
            return null;
        }
        
        return $dateObj->format('Y-m-d');
    }
    
    /**
     * 5. isWeekend($date) - Cek apakah hari weekend
     */
    public static function isWeekend($date) {
        $timestamp = strtotime($date);
        if ($timestamp === false) return false;
        
        $dayOfWeek = date('N', $timestamp);
        return ($dayOfWeek >= 6); // 6 = Saturday, 7 = Sunday
    }
}
?>
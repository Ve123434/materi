<?php
/**
 * WEEK 7 - BUILDER PATTERN: Validator Class
 * 
 * Class untuk validasi data dengan metode chaining (builder pattern)
 * Mendukung 6 validasi rules seperti di soal:
 * 1. numeric() - Validasi angka (int/float)
 * 2. between($min, $max) - Nilai antara min-max
 * 3. inArray($array) - Nilai dalam whitelist array
 * 4. unique($table, $column, $excludeId) - Unique check di database
 * 5. confirmed($field, $confirmation) - Field confirmation (password, email)
 * 6. dateFormat($format) - Validasi format tanggal
 */

class Validator {
    private $data = [];
    private $errors = [];
    private $db;
    
    // Field yang sedang divalidasi
    private $currentField;
    private $currentValue;
    
    /**
     * Constructor - Extend dari koneksi database
     */
    public function __construct($data = []) {
        global $koneksi;
        $this->db = $koneksi;
        $this->data = $data;
    }
    
    /**
     * Set field yang akan divalidasi
     */
    public function field($fieldName, $label = null) {
        $this->currentField = $fieldName;
        $this->currentValue = $this->data[$fieldName] ?? null;
        $this->currentLabel = $label ?? ucfirst(str_replace('_', ' ', $fieldName));
        return $this;
    }
    
    /**
     * 1. numeric() - Validasi angka (int/float)
     */
    public function numeric($message = null) {
        if (!empty($this->currentValue) && !is_numeric($this->currentValue)) {
            $msg = $message ?? "{$this->currentLabel} harus berupa angka.";
            $this->errors[$this->currentField][] = $msg;
        }
        return $this;
    }
    
    /**
     * 2. between($min, $max) - Nilai antara min-max
     */
    public function between($min, $max, $message = null) {
        if (!empty($this->currentValue)) {
            $value = is_numeric($this->currentValue) ? (float)$this->currentValue : strlen($this->currentValue);
            
            if ($value < $min || $value > $max) {
                $msg = $message ?? "{$this->currentLabel} harus antara {$min} dan {$max}.";
                $this->errors[$this->currentField][] = $msg;
            }
        }
        return $this;
    }
    
    /**
     * 3. inArray($array) - Nilai dalam whitelist array
     */
    public function inArray($array, $message = null) {
        if (!empty($this->currentValue) && !in_array($this->currentValue, $array)) {
            $msg = $message ?? "{$this->currentLabel} tidak valid.";
            $this->errors[$this->currentField][] = $msg;
        }
        return $this;
    }
    
    /**
     * 4. unique($table, $column, $excludeId) - Unique check di database
     */
    public function unique($table, $column, $excludeId = null, $message = null) {
        if (!empty($this->currentValue)) {
            $query = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
            $params = [$this->currentValue];
            $types = "s";
            
            if ($excludeId !== null) {
                $query .= " AND id_{$table} != ?";
                $params[] = $excludeId;
                $types .= "i";
            }
            
            $stmt = $this->db->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            
            if ($row['count'] > 0) {
                $msg = $message ?? "{$this->currentLabel} '{$this->currentValue}' sudah digunakan.";
                $this->errors[$this->currentField][] = $msg;
            }
        }
        return $this;
    }
    
    /**
     * 5. confirmed($field, $confirmation) - Field confirmation
     */
    public function confirmed($confirmationField, $message = null) {
        $confirmValue = $this->data[$confirmationField] ?? null;
        
        if ($this->currentValue !== $confirmValue) {
            $msg = $message ?? "{$this->currentLabel} tidak cocok dengan konfirmasi.";
            $this->errors[$this->currentField][] = $msg;
        }
        return $this;
    }
    
    /**
     * 6. dateFormat($format) - Validasi format tanggal
     */
    public function dateFormat($format = 'Y-m-d', $message = null) {
        if (!empty($this->currentValue)) {
            $date = DateTime::createFromFormat($format, $this->currentValue);
            
            if (!$date || $date->format($format) !== $this->currentValue) {
                $msg = $message ?? "{$this->currentLabel} harus dalam format {$format}.";
                $this->errors[$this->currentField][] = $msg;
            }
        }
        return $this;
    }
    
    /**
     * Validasi wajib isi (required)
     */
    public function required($message = null) {
        if (empty($this->currentValue) && $this->currentValue !== '0') {
            $msg = $message ?? "{$this->currentLabel} wajib diisi.";
            $this->errors[$this->currentField][] = $msg;
        }
        return $this;
    }
    
    /**
     * Cek apakah validasi berhasil
     */
    public function isValid() {
        return empty($this->errors);
    }
    
    /**
     * Get error messages
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Get error messages sebagai string (untuk flash message)
     */
    public function getErrorString($separator = '<br>') {
        $allErrors = [];
        foreach ($this->errors as $fieldErrors) {
            $allErrors = array_merge($allErrors, $fieldErrors);
        }
        return implode($separator, $allErrors);
    }
}
?>
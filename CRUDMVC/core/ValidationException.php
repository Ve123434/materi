<?php

namespace App\Core;

/**
 * Custom Exception untuk Validator.
 * Ini membawa data error dan input lama (old input)
 * sehingga bisa ditampilkan kembali di form setelah redirect.
 */
class ValidationException extends \Exception
{
    protected array $errors;
    protected array $old;

    /**
     * Factory method untuk membuat instance exception.
     */
    public static function withErrors(array $errors, array $old): self
    {
        $exception = new self("Validasi gagal.");
        $exception->errors = $errors;
        
        // Jangan simpan password atau konfirmasinya di 'old' data
        unset($old['password']);
        unset($old['password_confirmation']);
        
        $exception->old = $old;

        return $exception;
    }

    /**
     * Mengambil semua pesan error.
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Mengambil input lama (untuk mengisi form kembali).
     */
    public function getOld(): array
    {
        return $this->old;
    }
}

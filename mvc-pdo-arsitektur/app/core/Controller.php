<?php
// INI ADALAH ISI FILE: app/core/Controller.php
/*
 * Base Controller
 * Memuat model dan view
 */
class Controller {
    // Memuat model
    public function model($model){
        // Panggil file model
        require_once 'app/models/' . $model . '.php';
        // Instansiasi model
        return new $model();
    }

    // Memuat view
    public function view($view, $data = []){
        // Cek file view
        if(file_exists('app/views/' . $view . '.php')){
            require_once 'app/views/' . $view . '.php';
        } else {
            // View tidak ada
            die('View tidak ditemukan: ' . $view);
        }
    }
}
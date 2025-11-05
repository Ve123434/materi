<?php
/*
 * App Core Class
 * Membuat URL & memuat core controller
 * Format URL - /controller/method/params
 */
class App {
    protected $currentController = 'Projects'; // Controller default
    protected $currentMethod = 'index';
    protected $params = [];

    public function __construct(){
        $url = $this->getUrl();

        // Cari controller
        if(isset($url[0]) && file_exists('app/controllers/' . ucwords($url[0]). '.php')){
            // Jika ada, set sebagai controller
            $this->currentController = ucwords($url[0]);
            unset($url[0]);
        }

        // Panggil controller
        require_once 'app/controllers/'. $this->currentController . '.php';

        // Instansiasi class controller
        $this->currentController = new $this->currentController;

        // Cek method (bagian kedua dari url)
        if(isset($url[1])){
            if(method_exists($this->currentController, $url[1])){
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // Ambil params
        $this->params = $url ? array_values($url) : [];

        // Panggil callback dengan array parameter
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl(){
        if(isset($_GET['url'])){
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}
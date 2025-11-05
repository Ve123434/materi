<?php
// Mulai session untuk flash message (notifikasi)
session_start();

// Tentukan controller default
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) : 'Kegiatan';
$controllerFile = __DIR__ . "/../controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    include_once($controllerFile);

    // Cek jika class ada
    if (class_exists($controllerName)) {
        $controller = new $controllerName();

        // Tentukan action default
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';
        $id = isset($_GET['id']) ? $_GET['id'] : null;

        // Panggil method sesuai action
        if (method_exists($controller, $action)) {
            if ($id !== null) {
                $controller->$action($id);
            } else {
                $controller->$action();
            }
        } else {
            echo "Action '$action' tidak ditemukan di controller '$controllerName'!";
        }
    } else {
        echo "Class controller '$controllerName' tidak ditemukan!";
    }
} else {
    echo "File controller '$controllerFile' tidak ditemukan!";
}
?>

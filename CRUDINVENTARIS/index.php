<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'index';

if ($page == 'index') {
    include 'views/inventaris/index.php';
} elseif ($page == 'tambah') {
    include 'views/inventaris/tambah.php';
} elseif ($page == 'edit' && isset($_GET['id'])) {
    include 'views/inventaris/edit.php';
} elseif ($page == 'hapus' && isset($_GET['id'])) {
    include 'controllers/Inventaris.php';
    hapus_inventaris($_GET['id']);
    header('Location: index.php');
    exit;
} elseif ($page == 'simpan_tambah') {
    include 'controllers/Inventaris.php';
    simpan_tambah($_POST);
    header('Location: index.php');
    exit;
} elseif ($page == 'simpan_edit' && isset($_GET['id'])) {
    include 'controllers/Inventaris.php';
    simpan_edit($_GET['id'], $_POST);
    header('Location: index.php');
    exit;
} else {
    echo "Halaman tidak ditemukan.";
}
?>
<?php
include_once(__DIR__ . '/../models/Inventaris_model.php');

function simpan_tambah($data) {
    $model = new Inventaris_model();
    $model->tambah($data);
}

function simpan_edit($id, $data) {
    $model = new Inventaris_model();
    $model->update($id, $data);
}

function hapus_inventaris($id) {
    $model = new Inventaris_model();
    $model->hapus($id);
}
?>
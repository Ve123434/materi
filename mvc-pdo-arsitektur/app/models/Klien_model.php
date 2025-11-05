<?php
// ISI LENGKAP: app/models/Klien_model.php

class Klien_model {
    private QueryBuilder $db;
    private string $table = 'klien';

    public function __construct() {
        $this->db = new QueryBuilder();
    }

    public function getAllKlien() {
        return $this->db->table($this->table)
            ->select()
            ->orderBy('nama_klien', 'ASC')
            ->get();
    }

    public function getKlienById($id) {
        return $this->db->table($this->table)
            ->select()
            ->where('id', '=', $id)
            ->first();
    }

    public function addKlien($data) {
        // 1. Hapus data "sampah"
        unset($data['errors']); // <-- INI SOLUSINYA

        // 2. Kirim $data yang sudah bersih
        return $this->db->table($this->table)
            ->insert($data);
    }

    public function updateKlien($data) {
        // 1. Ambil ID
        $id = $data['id'];
        
        // 2. Hapus data "sampah"
        unset($data['id']);
        unset($data['errors']); 

        // 3. Kirim $data yang sudah bersih
        return $this->db->table($this->table)
            ->where('id', '=', $id)
            ->update($data);
    }

    public function deleteKlien($id) {
        return $this->db->table($this->table)
            ->where('id', '=', $id)
            ->delete();
    }
}
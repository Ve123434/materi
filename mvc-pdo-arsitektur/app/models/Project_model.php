<?php
// ISI LENGKAP: app/models/Project_model.php

class Project_model {
    private QueryBuilder $db;
    private string $table = 'proyek_arsitektur';

    public function __construct() {
        $this->db = new QueryBuilder();
    }

    public function getAllProjectsWithClient() {
        return $this->db->table($this->table)
            ->select([
                'proyek_arsitektur.*', 
                'klien.nama_klien', 
                'klien.perusahaan'
            ])
            ->join('klien', 'proyek_arsitektur.id_klien', '=', 'klien.id')
            ->orderBy('proyek_arsitektur.tanggal_mulai', 'DESC')
            ->get();
    }

    public function getProjectById($id) {
        return $this->db->table($this->table)
            ->select()
            ->where('id', '=', $id)
            ->first();
    }

    // ---- PERBAIKAN DI FUNGSI INI ----
    public function addProject($data) {
        // 1. Hapus semua data "sampah"
        unset($data['klien_list']); // <-- INI SOLUSINYA
        unset($data['errors']);     // <-- INI SOLUSINYA

        // 2. Kirim $data yang sudah bersih
        return $this->db->table($this->table)
            ->insert($data);
    }
    // ---- BATAS PERBAIKAN ----

    public function updateProject($data) {
        // 1. Ambil ID
        $id = $data['id'];
        
        // 2. Hapus semua data "sampah"
        unset($data['id']); 
        unset($data['klien_list']); 
        unset($data['errors']);     

        // 3. Kirim $data yang sudah bersih
        return $this->db->table($this->table)
            ->where('id', '=', $id)
            ->update($data); 
    }

    public function deleteProject($id) {
        return $this->db->table($this->table)
            ->where('id', '=', $id)
            ->delete();
    }
}
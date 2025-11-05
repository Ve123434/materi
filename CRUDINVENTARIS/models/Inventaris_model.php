<?php
include_once(__DIR__ . "/../koneksi.php");

class Inventaris_model {
    private $db;

    public function __construct() {
        global $koneksi;
        $this->db = $koneksi;
    }

    public function getAll() {
        $query = "SELECT * FROM inventaris ORDER BY id_inventaris DESC";
        $result = mysqli_query($this->db, $query);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    public function getById($id) {
        $id = mysqli_real_escape_string($this->db, $id);
        $query = "SELECT * FROM inventaris WHERE id_inventaris = '$id'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }

    public function tambah($data) {
        $nama = mysqli_real_escape_string($this->db, $data['nama_barang']);
        $jumlah = mysqli_real_escape_string($this->db, $data['jumlah']);
        $kondisi = mysqli_real_escape_string($this->db, $data['kondisi']);
        $lokasi = mysqli_real_escape_string($this->db, $data['lokasi']);
        $keterangan = mysqli_real_escape_string($this->db, $data['keterangan']);

        $query = "INSERT INTO inventaris (nama_barang, jumlah, kondisi, lokasi, keterangan) 
                  VALUES ('$nama', '$jumlah', '$kondisi', '$lokasi', '$keterangan')";
        return mysqli_query($this->db, $query);
    }

    public function update($id, $data) {
        $id = mysqli_real_escape_string($this->db, $id);
        $nama = mysqli_real_escape_string($this->db, $data['nama_barang']);
        $jumlah = mysqli_real_escape_string($this->db, $data['jumlah']);
        $kondisi = mysqli_real_escape_string($this->db, $data['kondisi']);
        $lokasi = mysqli_real_escape_string($this->db, $data['lokasi']);
        $keterangan = mysqli_real_escape_string($this->db, $data['keterangan']);

        $query = "UPDATE inventaris SET 
                  nama_barang = '$nama',
                  jumlah = '$jumlah',
                  kondisi = '$kondisi',
                  lokasi = '$lokasi',
                  keterangan = '$keterangan'
                  WHERE id_inventaris = '$id'";
        return mysqli_query($this->db, $query);
    }

    public function hapus($id) {
        $id = mysqli_real_escape_string($this->db, $id);
        $query = "DELETE FROM inventaris WHERE id_inventaris = '$id'";
        return mysqli_query($this->db, $query);
    }
}
?>
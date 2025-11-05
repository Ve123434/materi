<?php
// Pastikan koneksi di-include (karena ini file baru)
include_once(__DIR__ . "/../koneksi.php");

class Peserta_model {
    private $db;

    public function __construct() {
        global $koneksi;
        $this->db = $koneksi;
    }

    public function getAllByKegiatan($id_kegiatan) {
        $query = "SELECT * FROM peserta WHERE id_kegiatan = ? ORDER BY nama_peserta ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id_kegiatan);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }

    public function getById($id_peserta) {
        $query = "SELECT * FROM peserta WHERE id_peserta = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id_peserta);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function tambah($data) {
        $query = "INSERT INTO peserta (id_kegiatan, nama_peserta, email_peserta) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iss",
            $data['id_kegiatan'],
            $data['nama_peserta'],
            $data['email_peserta']
        );
        
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function hapus($id_peserta) {
        $query = "DELETE FROM peserta WHERE id_peserta = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id_peserta);
        
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}
?>

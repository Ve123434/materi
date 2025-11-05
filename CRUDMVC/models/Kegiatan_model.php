<?php
include_once(__DIR__ . "/../koneksi.php");

class Kegiatan_model {
    private $db;

    public function __construct() {
        global $koneksi;
        $this->db = $koneksi;
    }

    // ... (Fungsi getAllPaginated, countAll, getById, isNamaKegiatanUnique, tambah, update, hapus, getDeleted, restore biarkan saja) ...
    public function getAllPaginated($search, $sortBy, $sortDir, $page, $perPage, $tipeFilter = null) {
        $query = "SELECT * FROM kegiatan WHERE deleted_at IS NULL";
        $params = [];
        $types = "";
        if (!empty($search)) {
            $query .= " AND nama_kegiatan LIKE ?";
            $searchParam = "%" . $search . "%";
            $params[] = &$searchParam;
            $types .= "s";
        }
        if (!empty($tipeFilter) && $tipeFilter !== 'Semua') {
            $query .= " AND tipe_kegiatan = ?";
            $params[] = &$tipeFilter;
            $types .= "s";
        }
        $valid_columns = ['nama_kegiatan', 'tanggal', 'lokasi', 'penanggung_jawab', 'tipe_kegiatan'];
        $sortColumn = in_array($sortBy, $valid_columns) ? $sortBy : 'tanggal';
        $sortDirection = in_array(strtoupper($sortDir), ['ASC', 'DESC']) ? $sortDir : 'DESC';
        $query .= " ORDER BY $sortColumn $sortDirection";
        $offset = ($page - 1) * $perPage;
        $query .= " LIMIT ? OFFSET ?";
        $params[] = &$perPage;
        $params[] = &$offset;
        $types .= "ii";
        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
    public function countAll($search, $tipeFilter = null) {
        $query = "SELECT COUNT(*) as total FROM kegiatan WHERE deleted_at IS NULL";
        $params = [];
        $types = "";
        if (!empty($search)) {
            $query .= " AND nama_kegiatan LIKE ?";
            $searchParam = "%" . $search . "%";
            $params[] = &$searchParam;
            $types .= "s";
        }
        if (!empty($tipeFilter) && $tipeFilter !== 'Semua') {
            $query .= " AND tipe_kegiatan = ?";
            $params[] = &$tipeFilter;
            $types .= "s";
        }
        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int)$row['total'];
    }
    public function getById($id) {
        $query = "SELECT * FROM kegiatan WHERE id_kegiatan = ? AND deleted_at IS NULL";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }
    public function isNamaKegiatanUnique($nama_kegiatan, $excludeId = null) {
        $query = "SELECT id_kegiatan FROM kegiatan WHERE nama_kegiatan = ? AND deleted_at IS NULL";
        $params = [$nama_kegiatan];
        $types = "s";
        if ($excludeId !== null) {
            $query .= " AND id_kegiatan != ?";
            $params[] = $excludeId;
            $types .= "i";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->store_result();
        $count = $stmt->num_rows;
        $stmt->close();
        return $count === 0;
    }
    public function tambah($data) {
        $query = "INSERT INTO kegiatan (nama_kegiatan, tipe_kegiatan, tanggal, lokasi, penanggung_jawab, deskripsi) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssssss", 
            $data['nama_kegiatan'],
            $data['tipe_kegiatan'],
            $data['tanggal'],
            $data['lokasi'],
            $data['penanggung_jawab'],
            $data['deskripsi']
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    public function update($id, $data) {
        $query = "UPDATE kegiatan SET 
                    nama_kegiatan = ?,
                    tipe_kegiatan = ?,
                    tanggal = ?,
                    lokasi = ?,
                    penanggung_jawab = ?,
                    deskripsi = ?
                  WHERE id_kegiatan = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssssssi",
            $data['nama_kegiatan'],
            $data['tipe_kegiatan'],
            $data['tanggal'],
            $data['lokasi'],
            $data['penanggung_jawab'],
            $data['deskripsi'],
            $id
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    public function hapus($id) {
        $query = "UPDATE kegiatan SET deleted_at = NOW() WHERE id_kegiatan = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    public function getDeleted() {
        $query = "SELECT * FROM kegiatan WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC";
        $result = mysqli_query($this->db, $query);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }
    public function restore($id) {
        $query = "UPDATE kegiatan SET deleted_at = NULL WHERE id_kegiatan = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    
    // --- FUNGSI BARU UNTUK TUGAS 3.A & 3.B ---

    /**
     * TUGAS 3.A: Auto-Delete (Hard delete) data lebih dari X hari
     */
    public function autoDeleteOld($days = 30) {
        $query = "DELETE FROM kegiatan WHERE deleted_at IS NOT NULL AND deleted_at < NOW() - INTERVAL ? DAY";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $days);
        $stmt->execute();
        $affectedRows = $stmt->affected_rows; // Ambil jumlah baris yang terhapus
        $stmt->close();
        return $affectedRows; // Kirim balasan jumlah baris
    }

    /**
     * TUGAS 3.B: Bulk Restore (Pulihkan Pilihan)
     */
    public function restoreBulk($ids) {
        if (empty($ids) || !is_array($ids)) return 0;
        
        // Buat placeholders (?) sebanyak jumlah ID
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        // Buat string tipe data (misal: "iii" untuk 3 ID)
        $types = str_repeat('i', count($ids));

        $query = "UPDATE kegiatan SET deleted_at = NULL WHERE id_kegiatan IN ($placeholders) AND deleted_at IS NOT NULL";
        
        $stmt = $this->db->prepare($query);
        // ... (splat operator) untuk memasukkan array ID ke bind_param
        $stmt->bind_param($types, ...$ids); 
        $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        $stmt->close();
        return $affectedRows;
    }

    /**
     * TUGAS 3.B: Bulk Force Delete (Hapus Permanen Pilihan)
     */
    public function forceDeleteBulk($ids) {
        if (empty($ids) || !is_array($ids)) return 0;
        
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));

        $query = "DELETE FROM kegiatan WHERE id_kegiatan IN ($placeholders) AND deleted_at IS NOT NULL";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$ids);
        $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        $stmt->close();
        return $affectedRows;
    }

    // --- BATAS FUNGSI TUGAS 3 ---


    // ============================================================
    // WEEK 7: Methods untuk Factory Pattern (Biarkan saja)
    // ============================================================
    public function getByType($tipe) {
        $query = "SELECT * FROM kegiatan WHERE tipe_kegiatan = ? AND deleted_at IS NULL ORDER BY tanggal DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $tipe);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
    public function getByOrganizer($organizer) {
        $query = "SELECT * FROM kegiatan WHERE penanggung_jawab = ? AND deleted_at IS NULL ORDER BY tanggal DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $organizer);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
    public function getInDateRange($startDate, $endDate) {
        $query = "SELECT * FROM kegiatan 
                  WHERE tanggal BETWEEN ? AND ? 
                  AND deleted_at IS NULL 
                  ORDER BY tanggal ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
}
?>
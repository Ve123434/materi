<?php
// Pastikan model yang diperlukan di-include
include_once(__DIR__ . "/../models/Peserta_model.php");
include_once(__DIR__ . "/../models/Kegiatan_model.php"); // Untuk mengambil detail kegiatan

class Peserta {
    private $peserta_model;
    private $kegiatan_model;

    public function __construct() {
        $this->peserta_model = new Peserta_model();
        $this->kegiatan_model = new Kegiatan_model(); // Inisiasi model kegiatan
    }

    private function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Menampilkan daftar peserta untuk 1 kegiatan
     */
    public function index($id_kegiatan = null) {
        if ($id_kegiatan === null) {
            $id_kegiatan = isset($_GET['id_kegiatan']) ? $_GET['id_kegiatan'] : null;
        }

        if ($id_kegiatan === null) {
            $this->setFlash('error', 'ID Kegiatan tidak valid.');
            header("Location: index.php"); // Redirect ke halaman utama
            exit();
        }

        // Ambil data peserta
        $peserta_data = $this->peserta_model->getAllByKegiatan($id_kegiatan);
        
        // Ambil data kegiatan (untuk judul halaman)
        $kegiatan = $this->kegiatan_model->getById($id_kegiatan);

        if (!$kegiatan) {
            $this->setFlash('error', 'Data Kegiatan tidak ditemukan.');
            header("Location: index.php");
            exit();
        }

        $viewData = [
            'data_peserta' => $peserta_data,
            'kegiatan' => $kegiatan,
            'flash' => isset($_SESSION['flash']) ? $_SESSION['flash'] : null
        ];

        unset($_SESSION['flash']);
        include(__DIR__ . "/../views/peserta/index.php");
    }

    /**
     * Menambah peserta baru (form di handle di halaman index)
     */
    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_kegiatan = $_POST['id_kegiatan'];
            $data = [
                'id_kegiatan' => $id_kegiatan,
                'nama_peserta' => $_POST['nama_peserta'],
                'email_peserta' => $_POST['email_peserta']
            ];

            // Validasi sederhana
            if (empty($data['nama_peserta']) || empty($data['id_kegiatan'])) {
                $this->setFlash('error', 'Nama Peserta wajib diisi.');
            } else {
                if ($this->peserta_model->tambah($data)) {
                    $this->setFlash('success', 'Peserta berhasil ditambahkan.');
                } else {
                    $this->setFlash('error', 'Gagal menambahkan peserta.');
                }
            }
            
            // Redirect kembali ke halaman daftar peserta
            header("Location: index.php?controller=Peserta&action=index&id_kegiatan=" . $id_kegiatan);
            exit();
        }
    }

    /**
     * Menghapus peserta
     */
    public function hapus($id_peserta) {
        // Ambil id_kegiatan DULU sebelum dihapus, untuk redirect
        $peserta = $this->peserta_model->getById($id_peserta);
        if ($peserta) {
            $id_kegiatan = $peserta['id_kegiatan'];
            if ($this->peserta_model->hapus($id_peserta)) {
                $this->setFlash('success', 'Peserta berhasil dihapus.');
            } else {
                $this->setFlash('error', 'Gagal menghapus peserta.');
            }
            header("Location: index.php?controller=Peserta&action=index&id_kegiatan=" . $id_kegiatan);
        } else {
            $this->setFlash('error', 'Data peserta tidak ditemukan.');
            header("Location: index.php"); // Redirect ke index utama
        }
        exit();
    }
}
?>
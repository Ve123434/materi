<?php
include_once(__DIR__ . "/../models/Kegiatan_model.php");
include_once(__DIR__ . "/../core/Validator.php");
include_once(__DIR__ . "/../core/Crsf.php"); 
include_once(__DIR__ . "/../helpers/Sanitizer.php");
include_once(__DIR__ . "/../helpers/DataHelper.php");

class Kegiatan {
    private $model;

    public function __construct() {
        $this->model = new Kegiatan_model();
    }

    private function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    // ... (Fungsi index() kamu biarkan saja, sudah benar) ...
    public function index() {
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $tipeFilter = isset($_GET['tipe']) ? $_GET['tipe'] : 'Semua';
        $valid_sort_columns = ['nama_kegiatan', 'tanggal', 'lokasi', 'penanggung_jawab', 'tipe_kegiatan'];
        $sortBy = isset($_GET['sort']) && in_array($_GET['sort'], $valid_sort_columns) ? $_GET['sort'] : 'tanggal';
        $sortDir = isset($_GET['dir']) && in_array(strtoupper($_GET['dir']), ['ASC', 'DESC']) ? strtoupper($_GET['dir']) : 'DESC';
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 5;
        $data = $this->model->getAllPaginated($search, $sortBy, $sortDir, $page, $perPage, $tipeFilter);
        $totalItems = $this->model->countAll($search, $tipeFilter);
        $totalPages = ceil($totalItems / $perPage);
        $viewData = [
            'data' => $data,
            'totalItems' => $totalItems,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'perPage' => $perPage,
            'search' => $search,
            'tipeFilter' => $tipeFilter,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            'flash' => isset($_SESSION['flash']) ? $_SESSION['flash'] : null
        ];
        if (isset($_SESSION['flash'])) {
            unset($_SESSION['flash']);
        }
        include(__DIR__ . "/../views/kegiatan/index.php");
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ... (Bagian 'POST' ini sudah benar) ...
            Csrf::verifyOrFail('index.php?action=tambah');
            $data = [
                'nama_kegiatan' => trim($_POST['nama_kegiatan']),
                'tipe_kegiatan' => $_POST['tipe_kegiatan'],
                'tanggal' => $_POST['tanggal'],
                'lokasi' => trim($_POST['lokasi']),
                'penanggung_jawab' => Sanitizer::name($_POST['penanggung_jawab']),
                'deskripsi' => trim($_POST['deskripsi'])
            ];
            $validator = new Validator($data);
            $validator->field('nama_kegiatan', 'Nama Kegiatan')
                      ->required()
                      ->unique('kegiatan', 'nama_kegiatan');
            $validator->field('tipe_kegiatan', 'Tipe Kegiatan')
                      ->required()
                      ->inArray(['Workshop', 'Seminar', 'Pelatihan', 'Rapat', 'Lainnya']);
            $validator->field('tanggal', 'Tanggal')
                      ->required()
                      ->dateFormat('Y-m-d');
            $validator->field('lokasi', 'Lokasi')
                      ->required();
            $validator->field('penanggung_jawab', 'Penanggung Jawab')
                      ->required();

            if ($validator->isValid()) {
                if ($this->model->tambah($data)) {
                    $this->setFlash('success', 'Data berhasil ditambahkan!');
                    header("Location: index.php");
                    exit();
                } else {
                    $this->setFlash('error', 'Gagal menambahkan data. Terjadi kesalahan database.');
                    $_SESSION['old_input'] = $data;
                }
            } else {
                $this->setFlash('error', $validator->getErrorString());
                $_SESSION['old_input'] = $data;
            }
            header("Location: index.php?action=tambah");
            exit();

        } else {
            // Tampilkan form tambah
            // (Ini kode yang aku tambahkan di chat sebelumnya, pastikan ada)
            $csrf_token_field = Csrf::generateTokenField(); 
            $viewData = [
                'flash' => isset($_SESSION['flash']) ? $_SESSION['flash'] : null,
                'old_input' => isset($_SESSION['old_input']) ? $_SESSION['old_input'] : null,
                'csrf_token_field' => $csrf_token_field // <-- Kirim token ke View
            ];
            
            unset($_SESSION['flash']);
            unset($_SESSION['old_input']);

            include(__DIR__ . "/../views/kegiatan/tambah.php");
        }
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ... (Bagian 'POST' ini sudah benar) ...
            Csrf::verifyOrFail("index.php?action=edit&id=$id");
            $data = [
                'nama_kegiatan' => trim($_POST['nama_kegiatan']),
                'tipe_kegiatan' => $_POST['tipe_kegiatan'],
                'tanggal' => $_POST['tanggal'],
                'lokasi' => trim($_POST['lokasi']),
                'penanggung_jawab' => Sanitizer::name($_POST['penanggung_jawab']),
                'deskripsi' => trim($_POST['deskripsi'])
            ];
            $validator = new Validator($data);
            $validator->field('nama_kegiatan', 'Nama Kegiatan')
                      ->required()
                      ->unique('kegiatan', 'nama_kegiatan', $id);
            // ... (validasi lain) ...
            $validator->field('tipe_kegiatan', 'Tipe Kegiatan')->required()->inArray(['Workshop', 'Seminar', 'Pelatihan', 'Rapat', 'Lainnya']);
            $validator->field('tanggal', 'Tanggal')->required()->dateFormat('Y-m-d');
            $validator->field('lokasi', 'Lokasi')->required();
            $validator->field('penanggung_jawab', 'Penanggung Jawab')->required();

            if ($validator->isValid()) {
                if ($this->model->update($id, $data)) {
                    $this->setFlash('success', 'Data berhasil diupdate!');
                    header("Location: index.php");
                    exit();
                } else {
                    $this->setFlash('error', 'Gagal mengupdate data. Terjadi kesalahan database.');
                    $_SESSION['old_input'] = $data;
                }
            } else {
                $this->setFlash('error', $validator->getErrorString());
                $_SESSION['old_input'] = $data;
            }
            header("Location: index.php?action=edit&id=$id");
            exit();

        } else {
            // Tampilkan form edit
            $kegiatan = isset($_SESSION['old_input']) ? $_SESSION['old_input'] : $this->model->getById($id);
            
            if (!$kegiatan && !isset($_SESSION['old_input'])) {
                 $this->setFlash('error', 'Data kegiatan tidak ditemukan.');
                 header("Location: index.php");
                 exit();
            }

            // <-- AKU TAMBAHKAN INI UNTUK FIX ERROR CSRF DI HALAMAN EDIT
            $csrf_token_field = Csrf::generateTokenField();
            
            $viewData = [
                'kegiatan' => $kegiatan,
                'flash' => isset($_SESSION['flash']) ? $_SESSION['flash'] : null,
                'csrf_token_field' => $csrf_token_field // <-- Kirim token ke View
            ];

            unset($_SESSION['flash']);
            unset($_SESSION['old_input']);

            include(__DIR__ . "/../views/kegiatan/edit.php");
        }
    }

    // ... (Fungsi hapus(), recycleBin(), restore() kamu biarkan saja) ...
    public function hapus($id) {
        if ($this->model->hapus($id)) {
            $this->setFlash('success', 'Data berhasil dihapus (soft delete).');
        } else {
            $this->setFlash('error', 'Gagal menghapus data.');
        }
        header("Location: index.php");
        exit();
    }
    public function recycleBin() {
        $data = $this->model->getDeleted();
        $viewData = [
            'data' => $data,
            'flash' => isset($_SESSION['flash']) ? $_SESSION['flash'] : null
        ];
        unset($_SESSION['flash']);
        include(__DIR__ . "/../views/kegiatan/recycle_bin.php");
    }
    public function restore($id) {
        if ($this->model->restore($id)) {
            $this->setFlash('success', 'Data berhasil dipulihkan.');
        } else {
            $this->setFlash('error', 'Gagal memulihkan data.');
        }
        header("Location: index.php?action=recycleBin");
        exit();
    }


    // --- FUNGSI BARU UNTUK TUGAS 3 ---

    /**
     * TUGAS 3.A: Auto-Delete (Aksi Baru)
     */
    public function autoDelete() {
        $deletedRows = $this->model->autoDeleteOld(30); // 30 hari
        if ($deletedRows > 0) {
            $this->setFlash('success', "$deletedRows data lama (lebih dari 30 hari) berhasil dihapus permanen.");
        } else {
            $this->setFlash('info', 'Tidak ada data lama yang dihapus.');
        }
        header("Location: index.php?action=recycleBin");
        exit();
    }

    /**
     * TUGAS 3.B: Bulk Actions (Aksi Baru)
     */
    public function bulkAction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['bulk_action'];
            $ids = isset($_POST['ids']) ? $_POST['ids'] : [];

            if (empty($ids) || !is_array($ids)) {
                $this->setFlash('error', 'Tidak ada data yang dipilih.');
                header("Location: index.php?action=recycleBin");
                exit();
            }
            
            // Validasi $ids adalah array of integers (untuk keamanan)
            $validatedIds = array_filter($ids, 'is_numeric');

            if (empty($validatedIds)) {
                $this->setFlash('error', 'Data yang dipilih tidak valid.');
                header("Location: index.php?action=recycleBin");
                exit();
            }

            $affectedRows = 0;
            if ($action == 'restore') {
                $affectedRows = $this->model->restoreBulk($validatedIds);
                $this->setFlash('success', "$affectedRows data berhasil dipulihkan.");
            } elseif ($action == 'force_delete') {
                $affectedRows = $this->model->forceDeleteBulk($validatedIds);
                $this->setFlash('success', "$affectedRows data berhasil dihapus permanen.");
            } else {
                $this->setFlash('error', 'Aksi yang dipilih tidak valid.');
            }
        }
        header("Location: index.php?action=recycleBin");
        exit();
    }
}
?>
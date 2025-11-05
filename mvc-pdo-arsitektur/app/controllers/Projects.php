<?php
class Projects extends Controller {
    public function __construct() {
        // Load DUA model
        $this->projectModel = $this->model('Project_model');
        $this->klienModel = $this->model('Klien_model');
    }

    // Halaman 1 (Daftar Proyek) - Fitur READ
    public function index() {
        // Ambil data dari model (fungsi yang sudah di-JOIN)
        $projects = $this->projectModel->getAllProjectsWithClient();
        
        $data = [
            'title' => 'Daftar Proyek Arsitektur',
            'projects' => $projects
        ];

        // Load view
        $this->view('templates/header', $data);
        $this->view('projects/index', $data);
        $this->view('templates/footer');
    }

    // Halaman 2 (Form Tambah) - Fitur CREATE
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id_klien' => trim($_POST['id_klien']), // Diubah
                'nama_proyek' => trim($_POST['nama_proyek']),
                'lokasi' => trim($_POST['lokasi']),
                'status' => trim($_POST['status']),
                'tanggal_mulai' => trim($_POST['tanggal_mulai']),
                'klien_list' => [], // Untuk diisi jika ada error
                'errors' => []
            ];

            if (empty($data['nama_proyek'])) { $data['errors']['nama_proyek'] = '...'; }
            if (empty($data['id_klien'])) { $data['errors']['id_klien'] = 'Klien wajib dipilih'; }

            if (empty($data['errors'])) {
                if ($this->projectModel->addProject($data)) {
                    header('Location: ' . URLROOT . '/projects');
                } else {
                    die('Terjadi kesalahan saat menyimpan');
                }
            } else {
                // Jika error, ambil daftar klien lagi untuk ditampilkan di form
                $data['klien_list'] = $this->klienModel->getAllKlien();
                $this->view('templates/header', ['title' => 'Tambah Proyek']);
                $this->view('projects/create', $data);
                $this->view('templates/footer');
            }

        } else {
            // Ambil daftar klien untuk dropdown
            $klien_list = $this->klienModel->getAllKlien();

            $data = [
                'title' => 'Tambah Proyek Baru',
                'id_klien' => '',
                'nama_proyek' => '',
                'lokasi' => '',
                'status' => 'Perencanaan',
                'tanggal_mulai' => '',
                'klien_list' => $klien_list, // Kirim daftar klien ke view
                'errors' => []
            ];
            $this->view('templates/header', $data);
            $this->view('projects/create', $data);
            $this->view('templates/footer');
        }
    }

    // Halaman 2 (Form Edit) - Fitur UPDATE
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'id_klien' => trim($_POST['id_klien']), // Diubah
                'nama_proyek' => trim($_POST['nama_proyek']),
                'lokasi' => trim($_POST['lokasi']),
                'status' => trim($_POST['status']),
                'tanggal_mulai' => trim($_POST['tanggal_mulai']),
                'klien_list' => [],
                'errors' => []
            ];

            if (empty($data['nama_proyek'])) { $data['errors']['nama_proyek'] = '...'; }
            if (empty($data['id_klien'])) { $data['errors']['id_klien'] = '...'; }

            if (empty($data['errors'])) {
                if ($this->projectModel->updateProject($data)) {
                    header('Location: ' . URLROOT . '/projects');
                } else {
                    die('Terjadi kesalahan saat update');
                }
            } else {
                $data['klien_list'] = $this->klienModel->getAllKlien();
                $this->view('templates/header', ['title' => 'Edit Proyek']);
                $this->view('projects/edit', $data);
                $this->view('templates/footer');
            }

        } else {
            $project = $this->projectModel->getProjectById($id);
            $klien_list = $this->klienModel->getAllKlien();
            
            $data = [
                'title' => 'Edit Proyek',
                'id' => $project['id'],
                'id_klien' => $project['id_klien'], // Diubah
                'nama_proyek' => $project['nama_proyek'],
                'lokasi' => $project['lokasi'],
                'status' => $project['status'],
                'tanggal_mulai' => $project['tanggal_mulai'],
                'klien_list' => $klien_list, // Kirim daftar klien
                'errors' => []
            ];
            $this->view('templates/header', $data);
            $this->view('projects/edit', $data);
            $this->view('templates/footer');
        }
    }

    // Aksi - Fitur DELETE
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             if ($this->projectModel->deleteProject($id)) {
                header('Location: ' . URLROOT . '/projects');
             } else {
                die('Terjadi kesalahan saat menghapus');
             }
        } else {
            header('Location: ' . URLROOT . '/projects');
        }
    }
}
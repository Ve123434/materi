<?php
class Klien extends Controller {
    public function __construct() {
        $this->klienModel = $this->model('Klien_model');
    }

    public function index() {
        $klien = $this->klienModel->getAllKlien();
        $data = [
            'title' => 'Kelola Data Klien',
            'klien' => $klien
        ];
        $this->view('templates/header', $data);
        $this->view('klien/index', $data);
        $this->view('templates/footer');
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'nama_klien' => trim($_POST['nama_klien']),
                'perusahaan' => trim($_POST['perusahaan']),
                'telepon' => trim($_POST['telepon']),
                'errors' => []
            ];

            if (empty($data['nama_klien'])) {
                $data['errors']['nama_klien'] = 'Nama klien wajib diisi';
            }

            if (empty($data['errors'])) {
                if ($this->klienModel->addKlien($data)) {
                    header('Location: ' . URLROOT . '/klien');
                } else {
                    die('Error');
                }
            } else {
                $this->view('templates/header', ['title' => 'Tambah Klien']);
                $this->view('klien/create', $data);
                $this->view('templates/footer');
            }
        } else {
            $data = [
                'title' => 'Tambah Klien Baru',
                'nama_klien' => '',
                'perusahaan' => '',
                'telepon' => '',
                'errors' => []
            ];
            $this->view('templates/header', $data);
            $this->view('klien/create', $data);
            $this->view('templates/footer');
        }
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'id' => $id,
                'nama_klien' => trim($_POST['nama_klien']),
                'perusahaan' => trim($_POST['perusahaan']),
                'telepon' => trim($_POST['telepon']),
                'errors' => []
            ];

            if (empty($data['nama_klien'])) {
                $data['errors']['nama_klien'] = 'Nama wajib diisi';
            }

            if (empty($data['errors'])) {
                if ($this->klienModel->updateKlien($data)) {
                    header('Location: ' . URLROOT . '/klien');
                } else {
                    die('Error');
                }
            } else {
                $this->view('templates/header', ['title' => 'Edit Klien']);
                $this->view('klien/edit', $data);
                $this->view('templates/footer');
            }
        } else {
            $klien = $this->klienModel->getKlienById($id);
            $data = [
                'title' => 'Edit Klien',
                'id' => $klien['id'],
                'nama_klien' => $klien['nama_klien'],
                'perusahaan' => $klien['perusahaan'],
                'telepon' => $klien['telepon'],
                'errors' => []
            ];
            $this->view('templates/header', $data);
            $this->view('klien/edit', $data);
            $this->view('templates/footer');
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // PENTING: Seharusnya ada cek dulu apakah klien ini punya proyek
            // Tapi untuk simplifikasi tugas, kita langsung hapus (dan proyek terkait akan ikut terhapus karena ON DELETE CASCADE)
            if ($this->klienModel->deleteKlien($id)) {
                header('Location: ' . URLROOT . '/klien');
            } else {
                die('Error');
            }
        } else {
            header('Location: ' . URLROOT . '/klien');
        }
    }
}
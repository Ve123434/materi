<?php
/**
 * TUGAS 2: Factory Pattern
 * Class ini bertindak sebagai 'Pabrik' untuk memproduksi data Kegiatan.
 * (Diadaptasi dari AppointmentFactory di soal)
 *
 * Pabrik ini membutuhkan 'Karyawan' (Model) untuk bekerja.
 */

// Panggil file 'Karyawan'-nya (Model)
// Model-nya sudah otomatis include koneksi.php
include_once(__DIR__ . '/../models/Kegiatan_model.php');

class KegiatanFactory {
    
    private $model;

    public function __construct() {
        // Saat Pabrik dibuat, dia 'merekrut' Karyawan (Model)
        $this->model = new Kegiatan_model();
    }

    /**
     * Metode Factory utama (Tugas 2)
     * 'Memproduksi' data kegiatan berdasarkan tipe kriteria.
     *
     * @param string $type Tipe produksi (misal: 'by_type', 'by_organizer')
     * @param string $value1 Kriteria 1
     * @param string $value2 Kriteria 2 (opsional, untuk date_range)
     * @return array Hasil data
     */
    public function create($type, $value1, $value2 = null) {
        
        switch ($type) {
            
            // Sesuai method di soal: createForPatient()
            // Kita ubah jadi:
            case 'by_type':
                // Memanggil method 'otot' dari model
                return $this->model->getByType($value1); 
            
            // Sesuai method di soal: createForDoctor()
            // Kita ubah jadi:
            case 'by_organizer':
                return $this->model->getByOrganizer($value1);
            
            // Sesuai method di soal: createInRange()
            case 'date_range':
                if ($value2 === null) {
                    throw new Exception("Tipe 'date_range' butuh 2 tanggal (value1 dan value2).");
                }
                return $this->model->getInDateRange($value1, $value2);

            default:
                throw new Exception("Tipe factory '$type' tidak dikenal.");
        }
    }
}
?>
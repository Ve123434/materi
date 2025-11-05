<?php
/**
 * WEEK 7 - FACTORY PATTERN: KegiatanFactory
 * 
 * Factory class untuk membuat berbagai jenis kegiatan
 * Sesuai dengan soal: Multiple Appointments & AppointmentFactory
 * 
 * Adaptasi ke konteks ITKM:
 * - create() -> createKegiatan()
 * - createMany() -> createManyKegiatan()
 * - createForPatient() -> createByType()
 * - createForDoctor() -> createByOrganizer()
 */

include_once(__DIR__ . "/../models/Kegiatan_model.php");

class KegiatanFactory {
    private $model;
    
    public function __construct() {
        $this->model = new Kegiatan_model();
    }
    
    /**
     * 1. createKegiatan() - Membuat 1 kegiatan baru
     * Equivalent: AppointmentFactory::create()
     */
    public function createKegiatan($data) {
        // Validasi data minimal
        if (empty($data['nama_kegiatan']) || empty($data['tanggal'])) {
            return false;
        }
        
        // Set default values
        $kegiatanData = [
            'nama_kegiatan' => $data['nama_kegiatan'],
            'tipe_kegiatan' => $data['tipe_kegiatan'] ?? 'Lainnya',
            'tanggal' => $data['tanggal'],
            'lokasi' => $data['lokasi'] ?? '',
            'penanggung_jawab' => $data['penanggung_jawab'] ?? '',
            'deskripsi' => $data['deskripsi'] ?? ''
        ];
        
        return $this->model->tambah($kegiatanData);
    }
    
    /**
     * 2. createManyKegiatan() - Membuat banyak kegiatan sekaligus
     * Equivalent: AppointmentFactory::createMany()
     */
    public function createManyKegiatan($dataArray) {
        $successCount = 0;
        $errors = [];
        
        foreach ($dataArray as $index => $data) {
            $result = $this->createKegiatan($data);
            if ($result) {
                $successCount++;
            } else {
                $errors[] = "Gagal membuat kegiatan ke-" . ($index + 1);
            }
        }
        
        return [
            'success' => $successCount,
            'total' => count($dataArray),
            'errors' => $errors
        ];
    }
    
    /**
     * 3. createByType() - Ambil kegiatan berdasarkan tipe
     * Equivalent: AppointmentFactory::createForPatient()
     */
    public function createByType($tipe) {
        $validTypes = ['Workshop', 'Seminar', 'Pelatihan', 'Rapat', 'Lainnya'];
        
        if (!in_array($tipe, $validTypes)) {
            return [];
        }
        
        return $this->model->getByType($tipe);
    }
    
    /**
     * 4. createByOrganizer() - Ambil kegiatan berdasarkan penanggung jawab
     * Equivalent: AppointmentFactory::createForDoctor()
     */
    public function createByOrganizer($organizer) {
        return $this->model->getByOrganizer($organizer);
    }
    
    /**
     * BONUS: createInRange() - Ambil kegiatan dalam rentang tanggal
     * Equivalent: AppointmentFactory::createInRange()
     */
    public function createInRange($startDate, $endDate) {
        return $this->model->getInDateRange($startDate, $endDate);
    }
}
?>
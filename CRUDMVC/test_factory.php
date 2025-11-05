<?php
// Set zona waktu (biar aman)
date_default_timezone_set('Asia/Makassar'); 

// 1. Panggil file 'Pabrik'-nya
// (Kita tidak perlu include model/koneksi lagi, 
// karena Factory sudah include Model, 
// dan Model sudah include Koneksi)
include_once(__DIR__ . "/factories/KegiatanFactory.php");

// Fungsi helper kecil biar rapi
function cetakHasil($data) {
    if (empty($data)) {
        echo "<i style='color: #888;'>-- Tidak ada data ditemukan --</i>";
    } else {
        echo "<pre style='background: #f4f4f4; padding: 10px; border-radius: 5px; border: 1px solid #ddd;'>";
        print_r($data);
        echo "</pre>";
    }
}

// Mulai HTML
echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>";
echo "<h1>Uji Coba Tugas 2: KegiatanFactory</h1>";
echo "<p>Menguji apakah 'Pabrik' bisa 'memproduksi' data dari Model.</p>";
echo "<hr>";

try {
    // 2. Buat 'Pabrik'-nya
    $factory = new KegiatanFactory();

    // 3. Tes 'by_type' (Cari yang 'Workshop')
    // (Ganti 'Workshop' dengan 'Rapat' atau 'Lainnya' kalau datamu nggak ada)
    echo "<h3>Tes 1: create('by_type', 'Workshop')</h3>";
    $data1 = $factory->create('by_type', 'Workshop');
    cetakHasil($data1);

    // 4. Tes 'by_organizer' (Cari yang 'BEM ITK')
    // (Ganti 'BEM ITK' dengan Penanggung Jawab yang ada di datamu)
    echo "<h3>Tes 2: create('by_organizer', 'BEM ITK')</h3>";
    $data2 = $factory->create('by_organizer', 'BEM ITK');
    cetakHasil($data2);

    // 5. Tes 'date_range' (Cari data di bulan Oktober 2025)
    echo "<h3>Tes 3: create('date_range', '2025-10-01', '2025-10-31')</h3>";
    $data3 = $factory->create('date_range', '2025-10-01', '2025-10-31');
    cetakHasil($data3);

} catch (Exception $e) {
    echo "<h2><b style='color:red;'>ERROR:</b></h2>";
    echo "<p style='color:red; background: #ffe0e0; padding: 10px; border-radius: 5px;'>" . $e->getMessage() . "</p>";
    echo "<p>Cek apakah file `koneksi.php` sudah benar, dan apakah class `Kegiatan_model` sudah ada.</p>";
}

echo "</div>";
?>
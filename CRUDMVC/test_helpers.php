<?php
// Set zona waktu agar konsisten (sesuai jam di log-mu)
date_default_timezone_set('Asia/Makassar'); 

// 1. Panggil file helper-nya
// Pastikan path-nya benar dari root
include_once(__DIR__ . "/helpers/DataHelper.php");

echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>";
echo "<h1>Uji Coba Tugas 4.B: DateHelper</h1>";
echo "<hr>";

// Data untuk testing
$tglLahir = '1995-05-10';
$tglAcara = '2025-11-03'; // Ini hari Senin
$tglSekarang = '2025-11-01'; // Ini hari Sabtu (weekend)
$tglAcaraLalu = '2025-10-25'; // Beberapa hari lalu

// 2. Tes 5 method
try {
    echo "<h3>1. format(\$tglAcara, 'd M Y')</h3>";
    echo "Input: '2025-11-03' -> Output: <b>" . DateHelper::format($tglAcara, 'd M Y') . "</b>"; // Output: 03 Nov 2025

    echo "<hr><h3>2. age(\$tglLahir, \$tglSekarang)</h3>";
    echo "Input: Lahir '1995-05-10', Sekarang '2025-11-01' -> Output: <b>" . DateHelper::age($tglLahir, $tglSekarang) . " tahun</b>"; // Output: 30

    echo "<hr><h3>3. diffHuman(\$tglAcaraLalu, \$tglSekarang)</h3>";
    echo "Input: Dulu '2025-10-25', Sekarang '2025-11-01' -> Output: <b>" . DateHelper::diffHuman($tglAcaraLalu, $tglSekarang) . "</b>"; // Output: 7 hari yang lalu

    echo "<hr><h3>4. toMysql('15/12/2025')</h3>";
    echo "Input: '15/12/2025' -> Output: <b>" . DateHelper::toMysql('15/12/2025') . "</b>"; // Output: 2025-12-15

    echo "<hr><h3>5. isWeekend()</h3>";
    echo "Cek \$tglSekarang ('2025-11-01', Sabtu): <b>" . (DateHelper::isWeekend($tglSekarang) ? 'BENAR (Weekend)' : 'SALAH (Bukan Weekend)') . "</b>";
    echo "<br>";
    echo "Cek \$tglAcara ('2025-11-03', Senin): <b>" . (DateHelper::isWeekend($tglAcara) ? 'SALAH (Weekend)' : 'BENAR (Bukan Weekend)') . "</b>";

} catch (Exception $e) {
    echo "<h2>ERROR:</h2>";
    echo "<p style='color:red;'>Pastikan kamu sudah membuat file <strong>helpers/DateHelper.php</strong> dan class-nya.</p>";
    echo "<p>Pesan Error: " . $e->getMessage() . "</p>";
}

echo "</div>";
?>
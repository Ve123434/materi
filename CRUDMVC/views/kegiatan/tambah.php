<?php
// Ekstrak data yang dikirim dari controller
extract($viewData);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kegiatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Kegiatan Baru</h2>
        
        <!-- POIN 4 & 5: Tampilkan Notifikasi Error Validasi -->
        <?php if (isset($flash) && $flash['type'] == 'error'): ?>
            <div class="alert alert-error">
                <strong>Gagal Menambahkan!</strong><br>
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="index.php?action=tambah">
                <!-- WEEK 7: CSRF Token -->
                <?= Csrf::generateTokenField() ?>
                
                <table class="form-table">
                    <tr>
                        <td>Nama Kegiatan:</td>
                        <td><input type="text" name="nama_kegiatan" value="<?= htmlspecialchars($old_input['nama_kegiatan'] ?? '') ?>" required></td>
                    </tr>
                    
                    <!-- WEEK 7: Dropdown Tipe Kegiatan -->
                    <tr>
                        <td>Tipe Kegiatan:</td>
                        <td>
                            <select name="tipe_kegiatan" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="Workshop" <?= isset($old_input['tipe_kegiatan']) && $old_input['tipe_kegiatan'] == 'Workshop' ? 'selected' : '' ?>>Workshop</option>
                                <option value="Seminar" <?= isset($old_input['tipe_kegiatan']) && $old_input['tipe_kegiatan'] == 'Seminar' ? 'selected' : '' ?>>Seminar</option>
                                <option value="Pelatihan" <?= isset($old_input['tipe_kegiatan']) && $old_input['tipe_kegiatan'] == 'Pelatihan' ? 'selected' : '' ?>>Pelatihan</option>
                                <option value="Rapat" <?= isset($old_input['tipe_kegiatan']) && $old_input['tipe_kegiatan'] == 'Rapat' ? 'selected' : '' ?>>Rapat</option>
                                <option value="Lainnya" <?= isset($old_input['tipe_kegiatan']) && $old_input['tipe_kegiatan'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>Tanggal:</td>
                        <td><input type="date" name="tanggal" value="<?= htmlspecialchars($old_input['tanggal'] ?? '') ?>" required></td>
                    </tr>
                    <tr>
                        <td>Lokasi:</td>
                        <td><input type="text" name="lokasi" value="<?= htmlspecialchars($old_input['lokasi'] ?? '') ?>" required></td>
                    </tr>
                    <tr>
                        <td>Penanggung Jawab:</td>
                        <td><input type="text" name="penanggung_jawab" value="<?= htmlspecialchars($old_input['penanggung_jawab'] ?? '') ?>" required></td>
                    </tr>
                    <tr>
                        <td>Deskripsi:</td>
                        <td><textarea name="deskripsi" rows="4"><?= htmlspecialchars($old_input['deskripsi'] ?? '') ?></textarea></td>
                    </tr>
                </table>
                
                <div class="button-container">
                    <button type="submit" class="btn">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
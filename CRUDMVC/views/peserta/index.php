<?php extract($viewData); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta - <?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Judul halaman mengambil nama kegiatan -->
        <h2 style="font-size: 26px;">Data Peserta</h2>
        <h3 style="text-align: center; margin-top: -20px; margin-bottom: 30px; color: #777; font-weight: 500;">
            Kegiatan: <?= htmlspecialchars($kegiatan['nama_kegiatan']) ?>
        </h3>
        
        <?php if (isset($flash)): ?>
            <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>
        
        <div class="header-actions">
            <a href="index.php" class="btn btn-secondary">&laquo; Kembali ke Daftar Kegiatan</a>
        </div>

        <!-- Form Tambah Peserta (Simple) -->
        <div class="form-container" style="max-width: 100%; margin-bottom: 30px; background: #f9f9f9; padding: 20px; border-radius: 10px;">
             <h4 style="margin-bottom: 15px; color: #667eea; font-size: 18px;">+ Tambah Peserta Baru</h4>
             <form method="POST" action="index.php?controller=Peserta&action=tambah" class="form-inline">
                <input type="hidden" name="id_kegiatan" value="<?= $kegiatan['id_kegiatan'] ?>">
                
                <div class="form-group">
                    <label>Nama Peserta:</label>
                    <input type="text" name="nama_peserta" placeholder="Nama..." required>
                </div>
                
                <div class="form-group">
                    <label>Email Peserta:</label>
                    <input type="email" name="email_peserta" placeholder="Email (opsional)...">
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-small">Simpan Peserta</button>
                </div>
             </form>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Peserta</th>
                    <th>Email Peserta</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($data_peserta) > 0): ?>
                    <?php $no = 1; foreach ($data_peserta as $peserta): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($peserta['nama_peserta']) ?></td>
                        <td><?= htmlspecialchars($peserta['email_peserta']) ?></td>
                        <td class="aksi-links">
                            <a href="index.php?controller=Peserta&action=hapus&id=<?= $peserta['id_peserta'] ?>" 
                               onclick="return confirm('Yakin ingin menghapus peserta ini?')" class="link-hapus">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 30px; color: #999;">
                            <strong>Belum ada peserta untuk kegiatan ini.</strong>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
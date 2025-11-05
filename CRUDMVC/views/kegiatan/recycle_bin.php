<?php extract($viewData); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycle Bin - Data Kegiatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Recycle Bin (Data Terhapus)</h2>
        
        <?php if (isset($flash)): ?>
            <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>
        
                <div class="header-actions" style="margin-bottom: 20px;">
            <a href="index.php" class="btn">&laquo; Kembali ke Data Utama</a>
            
            <a href="index.php?action=autoDelete" class="btn btn-secondary" 
               onclick="return confirm('Yakin ingin MENGHAPUS PERMANEN semua data yang telah dihapus lebih dari 30 hari?')">
                Bersihkan Data Lama (> 30 hari)
            </a>
        </div>
        
        <form action="index.php?action=bulkAction" method="POST">
            <table>
                <thead>
                    <tr>
                        <th style="width: 20px;"><input type="checkbox" id="select-all"></th>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal Hapus</th>
                                            </tr>
                </thead>
                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php $no = 1; foreach ($data as $kegiatan): ?>
                        <tr>
              _           <td><input type="checkbox" name="ids[]" value="<?= $kegiatan['id_kegiatan'] ?>" class="item-checkbox"></td>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></td>
                            <td><?= date('d/m/Y H:i:s', strtotime($kegiatan['deleted_at'])) ?></td>
                                                    </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                                                        <td colspan="4" style="text-align: center; padding: 30px; color: #999;">
                                <strong>Recycle Bin kosong.</strong>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
                        <div class="bulk-action-container" style="margin-top: 20px; display: flex; gap: 10px;">
                <select name="bulk_action" style="padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                    <option value="">-- Pilih Aksi Massal --</option>
                    <option value="restore">Pulihkan Pilihan</option>
                    <option value="force_delete">Hapus Permanen Pilihan</option>
        _       </select>
                <button type="submit" class="btn btn-secondary" onclick="return confirm('Yakin ingin melakukan aksi ini pada data yang dipilih?')">
                    Terapkan
                </button>
            </div>
        </form>
        
    </div>
    
    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('.item-checkbox');
            for (var i = 0; i < checkboxes.length; i++) {
  .             checkboxes[i].checked = this.checked;
            }
        });
    </script>
</body>
</html>
<?php
// Ekstrak data yang dikirim dari controller
extract($viewData);

// Helper function untuk URL sorting
function getSortUrl($column, $currentSortBy, $currentSortDir, $currentSearch, $currentTipe) {
    $newDir = ($currentSortBy == $column && $currentSortDir == 'ASC') ? 'DESC' : 'ASC';
    return "index.php?action=index&sort=$column&dir=$newDir&search=$currentSearch&tipe=$currentTipe";
}

// Helper function untuk URL pagination
function getPageUrl($page, $currentSearch, $currentSortBy, $currentSortDir, $currentTipe) {
    return "index.php?action=index&page=$page&search=$currentSearch&sort=$currentSortBy&dir=$currentSortDir&tipe=$currentTipe";
}

// Menghitung nomor urut untuk pagination
$startNo = (($currentPage - 1) * $perPage) + 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kegiatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Data Kegiatan</h2>
        
        <!-- POIN 4 & 5: Tampilkan Notifikasi (Flash Message) -->
        <?php if (isset($flash)): ?>
            <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>
        
        <div class="header-actions">
            <a href="index.php?action=tambah" class="btn">+ Tambah Kegiatan</a>
            <!-- POIN 6: Link ke Recycle Bin -->
            <a href="index.php?action=recycleBin" class="btn btn-secondary">Recycle Bin</a>
        </div>

        <!-- POIN 1: Form Pencarian + WEEK 7: Filter Tipe -->
        <div class="search-pagination-container">
            <form method="GET" action="index.php" class="search-form">
                <input type="hidden" name="action" value="index">
                <input type="hidden" name="sort" value="<?= htmlspecialchars($sortBy) ?>">
                <input type="hidden" name="dir" value="<?= htmlspecialchars($sortDir) ?>">
                
                <!-- WEEK 7: Dropdown Filter Tipe Kegiatan -->
                <select name="tipe" onchange="this.form.submit()">
                    <option value="Semua" <?= $tipeFilter == 'Semua' ? 'selected' : '' ?>>Semua Tipe</option>
                    <option value="Workshop" <?= $tipeFilter == 'Workshop' ? 'selected' : '' ?>>Workshop</option>
                    <option value="Seminar" <?= $tipeFilter == 'Seminar' ? 'selected' : '' ?>>Seminar</option>
                    <option value="Pelatihan" <?= $tipeFilter == 'Pelatihan' ? 'selected' : '' ?>>Pelatihan</option>
                    <option value="Rapat" <?= $tipeFilter == 'Rapat' ? 'selected' : '' ?>>Rapat</option>
                    <option value="Lainnya" <?= $tipeFilter == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
                
                <input type="text" name="search" placeholder="Cari Nama Kegiatan..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-small">Cari</button>
            </form>
        </div>
        <div class="table-wrapper">
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <!-- POIN 3: Header Tabel untuk Sorting -->
                    <th>
                        <a href="<?= getSortUrl('nama_kegiatan', $sortBy, $sortDir, $search, $tipeFilter) ?>">
                            Nama Kegiatan <?= $sortBy == 'nama_kegiatan' ? ($sortDir == 'ASC' ? '▲' : '▼') : '' ?>
                        </a>
                    </th>
                    <!-- WEEK 7: Kolom Tipe Kegiatan -->
                    <th>
                        <a href="<?= getSortUrl('tipe_kegiatan', $sortBy, $sortDir, $search, $tipeFilter) ?>">
                            Tipe <?= $sortBy == 'tipe_kegiatan' ? ($sortDir == 'ASC' ? '▲' : '▼') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="<?= getSortUrl('tanggal', $sortBy, $sortDir, $search, $tipeFilter) ?>">
                            Tanggal <?= $sortBy == 'tanggal' ? ($sortDir == 'ASC' ? '▲' : '▼') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="<?= getSortUrl('lokasi', $sortBy, $sortDir, $search, $tipeFilter) ?>">
                            Lokasi <?= $sortBy == 'lokasi' ? ($sortDir == 'ASC' ? '▲' : '▼') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="<?= getSortUrl('penanggung_jawab', $sortBy, $sortDir, $search, $tipeFilter) ?>">
                            Penanggung Jawab <?= $sortBy == 'penanggung_jawab' ? ($sortDir == 'ASC' ? '▲' : '▼') : '' ?>
                        </a>
                    </th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($data) > 0): ?>
                    <?php 
                    // WEEK 7: Import DateHelper untuk format tanggal
                    include_once(__DIR__ . "/../../helpers/DataHelper.php");
                    
                    foreach ($data as $kegiatan): 
                    ?>
                    <tr>
                        <td><?= $startNo++ ?></td>
                        <td><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></td>
                        <!-- WEEK 7: Tampilkan Tipe Kegiatan dengan badge warna -->
                        <td>
                            <span class="badge badge-<?= strtolower($kegiatan['tipe_kegiatan']) ?>">
                                <?= htmlspecialchars($kegiatan['tipe_kegiatan']) ?>
                            </span>
                        </td>
                        <!-- WEEK 7: Format tanggal dengan DateHelper -->
                        <td><?= DateHelper::format($kegiatan['tanggal'], 'd/m/Y') ?></td>
                        <td><?= htmlspecialchars($kegiatan['lokasi']) ?></td>
                        <td><?= htmlspecialchars($kegiatan['penanggung_jawab']) ?></td>
                        <td><?= htmlspecialchars($kegiatan['deskripsi']) ?></td>
                        <td class="aksi-links">
                            <a href="index.php?action=edit&id=<?= $kegiatan['id_kegiatan'] ?>">Edit</a> |
                            <!-- POIN 7: Link ke Modul Relasi (Peserta) -->
                            <a href="index.php?controller=Peserta&action=index&id_kegiatan=<?= $kegiatan['id_kegiatan'] ?>" class="link-peserta">Peserta</a> |
                            <!-- POIN 6: Link Hapus (Soft Delete) -->
                            <a href="index.php?action=hapus&id=<?= $kegiatan['id_kegiatan'] ?>" 
                               onclick="return confirm('Yakin ingin menghapus kegiatan ini? Data akan dipindah ke Recycle Bin.')" class="link-hapus">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px; color: #999;">
                            <strong>
                                <?php if (!empty($search)): ?>
                                    Tidak ada data kegiatan yang cocok dengan pencarian "<?= htmlspecialchars($search) ?>".
                                <?php elseif (!empty($tipeFilter) && $tipeFilter !== 'Semua'): ?>
                                    Tidak ada kegiatan dengan tipe "<?= htmlspecialchars($tipeFilter) ?>".
                                <?php else: ?>
                                    Belum ada data kegiatan.
                                <?php endif; ?>
                            </strong>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
        
        <!-- POIN 2: Navigasi Pagination -->
        <div class="search-pagination-container">
             <div class="pagination-info">
                Menampilkan <?= $startNo - 1 - count($data) + (count($data) > 0 ? 1 : 0) ?> 
                s.d <?= $startNo - 1 ?> dari <?= $totalItems ?> data
            </div>
            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="<?= getPageUrl($currentPage - 1, $search, $sortBy, $sortDir, $tipeFilter) ?>" class="btn btn-small">&laquo; Prev</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="<?= getPageUrl($i, $search, $sortBy, $sortDir, $tipeFilter) ?>" 
                       class="btn btn-small <?= $i == $currentPage ? 'btn-active' : 'btn-secondary' ?>">
                       <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= getPageUrl($currentPage + 1, $search, $sortBy, $sortDir, $tipeFilter) ?>" class="btn btn-small">Next &raquo;</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
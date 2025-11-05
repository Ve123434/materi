<?php
// INI ADALAH ISI LENGKAP FILE: app/views/projects/index.php
?>
<div class="card">
    <h2><?php echo $data['title']; ?></h2>
    <table>
        <thead>
            <tr>
                <th>ID</th> <th>Nama Proyek</th>
                <th>Klien (Perusahaan)</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tgl Mulai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['projects'] as $project) : ?>
                <tr>
                    <td><?php echo $project['id']; ?></td> <td><?php echo $project['nama_proyek']; ?></td>
                    <td><?php echo $project['nama_klien']; ?> (<?php echo $project['perusahaan']; ?>)</td>
                    <td><?php echo $project['lokasi']; ?></td>
                    <td><?php echo $project['status']; ?></td>
                    <td><?php echo $project['tanggal_mulai']; ?></td>
                    <td>
                        <a href="<?php echo URLROOT; ?>/projects/edit/<?php echo $project['id']; ?>" class="btn btn-warning" style="margin-right: 5px; color: #fff !important;">Edit</a>
                        
                        <form action="<?php echo URLROOT; ?>/projects/delete/<?php echo $project['id']; ?>" method="POST" style="display:inline;">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus proyek ini?');">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
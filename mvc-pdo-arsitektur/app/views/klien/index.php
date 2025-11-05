<?php
// INI ADALAH ISI LENGKAP FILE: app/views/klien/index.php
?>
<div class="card">
    <h2><?php echo $data['title']; ?></h2>
    <a href="<?php echo URLROOT; ?>/klien/create" class="btn btn-success" style="margin-bottom: 20px;">Tambah Klien Baru</a>
    
    <table>
        <thead>
            <tr>
                <th>ID</th> 
                <th>Nama Klien</th>
                <th>Perusahaan</th>
                <th>Telepon</th>
                <th>Aksi</th> 
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['klien'] as $k) : ?>
                <tr>
                    <td><?php echo $k['id']; ?></td>
                    <td><?php echo $k['nama_klien']; ?></td>
                    <td><?php echo $k['perusahaan']; ?></td>
                    <td><?php echo $k['telepon']; ?></td>
                    
                    <td>
                        <a href="<?php echo URLROOT; ?>/klien/edit/<?php echo $k['id']; ?>" class="btn btn-warning" style="margin-right: 5px; color: #fff !important;">Edit</a>
                        
                        <form action="<?php echo URLROOT; ?>/klien/delete/<?php echo $k['id']; ?>" method="POST" style="display:inline;">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin menghapus klien ini? Semua proyek terkait akan ikut terhapus!');">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
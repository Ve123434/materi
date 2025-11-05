<?php
// INI ADALAH ISI LENGKAP FILE: app/views/projects/edit.php
?>
<div class="card">
    <h2><?php echo $data['title']; ?></h2>
    <p>Ubah data proyek di bawah ini</p>
    <form action="<?php echo URLROOT; ?>/projects/edit/<?php echo $data['id']; ?>" method="POST">
        
        <div>
            <label for="id">ID Proyek (Tidak bisa diubah)</label>
            <input type="text" id="id" name="id" value="<?php echo $data['id']; ?>" readonly 
                   style="background-color: #eee; cursor: not-allowed;">
        </div>
        
        <div>
            <label for="id_klien">Klien: <sup>*</sup></label>
            <select name="id_klien">
                <option value="">-- Pilih Klien --</option>
                <?php foreach($data['klien_list'] as $klien) : ?>
                    <option value="<?php echo $klien['id']; ?>" <?php echo ($data['id_klien'] == $klien['id']) ? 'selected' : ''; ?>>
                        <?php echo $klien['nama_klien']; ?> (<?php echo $klien['perusahaan']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="text-danger"><?php echo $data['errors']['id_klien'] ?? ''; ?></span>
        </div>
        
        <div>
            <label for="nama_proyek">Nama Proyek: <sup>*</sup></label>
            <input type="text" name="nama_proyek" value="<?php echo $data['nama_proyek']; ?>">
            <span class="text-danger"><?php echo $data['errors']['nama_proyek'] ?? ''; ?></span>
        </div>
        
        <div>
            <label for="lokasi">Lokasi:</label>
            <input type="text" name="lokasi" value="<?php echo $data['lokasi']; ?>">
        </div>
        <div>
            <label for="status">Status:</label>
            <select name="status">
                <option value="Perencanaan" <?php echo ($data['status'] == 'Perencanaan') ? 'selected' : ''; ?>>Perencanaan</option>
                <option value="Desain" <?php echo ($data['status'] == 'Desain') ? 'selected' : ''; ?>>Desain</option>
                <option value="Konstruksi" <?php echo ($data['status'] == 'Konstruksi') ? 'selected' : ''; ?>>Konstruksi</option>
                <option value="Selesai" <?php echo ($data['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
            </select>
        </div>
        <div>
            <label for="tanggal_mulai">Tanggal Mulai:</label>
            <input type="date" name="tanggal_mulai" value="<?php echo $data['tanggal_mulai']; ?>">
        </div>

        <button type="submit" class="btn btn-success">Update Proyek</button>
        <a href="<?php echo URLROOT; ?>/projects" class="btn" style="background: #6c757d;">Batal</a>
    </form>
</div>
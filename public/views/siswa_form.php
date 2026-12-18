<?php $isEdit = ($mode ?? 'create') === 'edit'; ?>
<h1><?= $isEdit ? 'Ubah Data Siswa' : 'Tambah Data Siswa' ?></h1>

<form method="post" action="index.php?route=<?= $isEdit ? '/siswa/update' : '/siswa/store' ?>">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= e($siswa['id']) ?>">
    <?php endif; ?>

    <p>NIS: <input type="text" name="nis" value="<?= e($siswa['nis']) ?>" required></p>
    <p>Nama Lengkap: <input type="text" name="nama_lengkap" value="<?= e($siswa['nama_lengkap']) ?>" required></p>
    <p>Kelas: <input type="text" name="kelas" value="<?= e($siswa['kelas']) ?>" required></p>
    <p>Status:
        <select name="status_aktif">
            <option value="Aktif" <?= $siswa['status_aktif'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="Nonaktif" <?= $siswa['status_aktif'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
    </p>
    <button type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
</form>

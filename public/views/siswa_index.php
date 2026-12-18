<h1>Daftar Siswa (MVC)</h1>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ID</th><th>NIS</th><th>Nama Lengkap</th><th>Kelas</th><th>Status</th><th>Aksi</th>
    </tr>
    <?php foreach ($siswaList as $row): ?>
        <tr>
            <td><?= e($row['id']) ?></td>
            <td><?= e($row['nis']) ?></td>
            <td><?= e($row['nama_lengkap']) ?></td>
            <td><?= e($row['kelas']) ?></td>
            <td><?= e($row['status_aktif']) ?></td>
            <td>
                <a href="index.php?route=/siswa/edit&amp;id=<?= e($row['id']) ?>">Ubah</a>
                <form method="post" action="index.php?route=/siswa/delete" style="display:inline;">
                    <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

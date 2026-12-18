<h1>Identitas Kelompok</h1>
<p>Kelas: <?= e($meta['kelas']) ?></p>
<p>Program Studi: <?= e($meta['prodi']) ?></p>
<p>Fakultas: <?= e($meta['fakultas']) ?></p>
<p>Universitas: <?= e($meta['kampus']) ?></p>
<ul>
    <?php foreach ($anggota as $mhs): ?>
        <li><?= e($mhs['nama']) ?> (<?= e($mhs['nim']) ?>)</li>
    <?php endforeach; ?>
</ul>

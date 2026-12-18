<?php
declare(strict_types=1);

namespace Lab12\Controllers;

class InfoController
{
    public function kelompok(): void
    {
        $anggota = [
            ['nama' => 'Ega Apriliani', 'nim' => '24.24.032958'],
            ['nama' => 'Rahmansyah', 'nim' => '24.24.032255'],
        ];

        $meta = [
            'kelas'    => 'B (Online)',
            'prodi'    => 'Pendidikan Teknologi Informasi',
            'fakultas' => 'Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi',
            'kampus'   => 'Universitas Muhammadiyah Palangkaraya',
        ];

        require __DIR__ . '/../../public/views/layout_header.php';
        require __DIR__ . '/../../public/views/info_kelompok.php';
        require __DIR__ . '/../../public/views/layout_footer.php';
    }
}

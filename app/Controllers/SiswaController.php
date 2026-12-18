<?php
declare(strict_types=1);

namespace Lab12\Controllers;

use Lab12\Models\SiswaRepository;

class SiswaController
{
    public function __construct(private SiswaRepository $repository) {}

    public function index(): void
    {
        $siswaList = $this->repository->findAll();
        $this->render('siswa_index', ['siswaList' => $siswaList]);
    }

    public function createForm(): void
    {
        $this->render('siswa_form', [
            'mode'  => 'create',
            'siswa' => ['id' => '', 'nis' => '', 'nama_lengkap' => '', 'kelas' => '', 'status_aktif' => 'Aktif'],
        ]);
    }

    public function store(): void
    {
        $this->repository->create($_POST);
        header('Location: index.php?route=/siswa');
        exit;
    }

    public function editForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $siswa = $this->repository->findById($id);

        if ($siswa === null) {
            http_response_code(404);
            echo 'Data siswa tidak ditemukan';
            return;
        }

        $this->render('siswa_form', ['mode' => 'edit', 'siswa' => $siswa]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->repository->update($id, $_POST);
        header('Location: index.php?route=/siswa');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->repository->delete($id);
        header('Location: index.php?route=/siswa');
        exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../../public/views/layout_header.php';
        require __DIR__ . '/../../public/views/' . $view . '.php';
        require __DIR__ . '/../../public/views/layout_footer.php';
    }
}

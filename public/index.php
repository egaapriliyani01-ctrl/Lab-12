<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Models/SiswaRepository.php';
require_once __DIR__ . '/../app/Controllers/SiswaController.php';
require_once __DIR__ . '/../app/Controllers/InfoController.php';

use Lab12\Controllers\InfoController;
use Lab12\Controllers\SiswaController;
use Lab12\Core\Router;
use Lab12\Models\SiswaRepository;
use Lab12\Config\Database;

$repository = new SiswaRepository(new Database());
$siswaController = new SiswaController($repository);
$infoController = new InfoController();

$router = new Router();

// Route GET
$router->get('/', [$siswaController, 'index']);
$router->get('/siswa', [$siswaController, 'index']);
$router->get('/siswa/create', [$siswaController, 'createForm']);
$router->get('/siswa/edit', [$siswaController, 'editForm']);
$router->get('/kelompok', [$infoController, 'kelompok']);

// Route POST
$router->post('/siswa/store', [$siswaController, 'store']);
$router->post('/siswa/update', [$siswaController, 'update']);
$router->post('/siswa/delete', [$siswaController, 'delete']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_GET['route'] ?? '/');

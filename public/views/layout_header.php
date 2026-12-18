<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lab 12 - MVC OOP</title>
</head>
<body>
    <nav>
        <a href="index.php?route=/siswa">Daftar Siswa</a> |
        <a href="index.php?route=/siswa/create">Tambah Siswa</a> |
        <a href="index.php?route=/kelompok">Info Kelompok</a>
    </nav>
    <hr>

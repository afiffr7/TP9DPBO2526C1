<?php
// Front controller MVP: merangkai Model, View, dan Presenter, lalu merutekan request.
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';
require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

$modelKan = new TabelKandidat('localhost', 'mvp_db', 'root', '');
$viewKan = new ViewKandidat();
$presenterKan = new PresenterKandidat($modelKan, $viewKan);

$modelLow = new TabelLowongan('localhost', 'mvp_db', 'root', '');
$viewLow = new ViewLowongan();
$presenterLow = new PresenterLowongan($modelLow, $viewLow);

// Request POST menjalankan aksi perubahan data melalui Presenter dan Model.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tabel = $_POST['tabel'] ?? '';
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($tabel === 'kandidat') {
        if ($action === 'tambah') {
            $presenterKan->tambahKandidat(
                (string)($_POST['nama'] ?? ''),
                (string)($_POST['posisi'] ?? ''),
                (string)($_POST['domisili'] ?? ''),
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'ubah') {
            $presenterKan->ubahKandidat(
                $id,
                (string)($_POST['nama'] ?? ''),
                (string)($_POST['posisi'] ?? ''),
                (string)($_POST['domisili'] ?? ''),
                (int)($_POST['skorTes'] ?? 0),
                (int)($_POST['pengalamanTahun'] ?? 0)
            );
        } elseif ($action === 'hapus') {
            $presenterKan->hapusKandidat($id);
        }
    } elseif ($tabel === 'lowongan') {
        if ($action === 'tambah') {
            $presenterLow->tambahLowongan(
                (string)($_POST['judul'] ?? ''),
                (string)($_POST['deskripsi'] ?? ''),
                (string)($_POST['kategori'] ?? '')
            );
        } elseif ($action === 'ubah') {
            $presenterLow->ubahLowongan(
                $id,
                (string)($_POST['judul'] ?? ''),
                (string)($_POST['deskripsi'] ?? ''),
                (string)($_POST['kategori'] ?? '')
            );
        } elseif ($action === 'hapus') {
            $presenterLow->hapusLowongan($id);
        }
    } else {
        http_response_code(400);
        exit('Tabel tidak valid.');
    }

    http_response_code(400);
    exit('Aksi tidak valid.');
} else {
    // Request GET memilih tabel dan layar yang akan ditampilkan oleh Presenter.
    $screen = $_GET['screen'] ?? 'list';
    $tabel = $_GET['tabel'] ?? 'kandidat';

    if ($tabel === 'kandidat') {
        if ($screen === 'add') {
            echo $presenterKan->tampilkanFormKandidat();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenterKan->tampilkanFormKandidat((int)$_GET['id']);
        } else {
            echo $presenterKan->tampilkanKandidat();
        }
    } elseif ($tabel === 'lowongan') {
        if ($screen === 'add') {
            echo $presenterLow->tampilkanFormLowongan();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenterLow->tampilkanFormLowongan((int)$_GET['id']);
        } else {
            echo $presenterLow->tampilkanLowongan();
        }
    } else {
        http_response_code(400);
        exit('Tabel tidak valid.');
    }
}
?>


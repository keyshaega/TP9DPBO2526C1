<?php
declare(strict_types=1);

require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

function redirectTo(string $module): void {
    header('Location: index.php?modul=' . urlencode($module));
    exit;
}
$module = $_POST['modul'] ?? $_GET['modul'] ?? 'kandidat';
if (!in_array($module, ['kandidat','lowongan'], true)) $module='kandidat';

try {
    if ($module === 'kandidat') {
        $presenter = new PresenterKandidat(new TabelKandidat(), new ViewKandidat());
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $action=$_POST['aksi'] ?? '';
            if ($action==='tambah') $presenter->tambahKandidat(trim($_POST['nama']??''),trim($_POST['posisi']??''),trim($_POST['domisili']??''),(int)($_POST['skorTes']??-1),(int)($_POST['pengalamanTahun']??-1));
            elseif ($action==='ubah') $presenter->ubahKandidat((int)($_POST['id']??0),trim($_POST['nama']??''),trim($_POST['posisi']??''),trim($_POST['domisili']??''),(int)($_POST['skorTes']??-1),(int)($_POST['pengalamanTahun']??-1));
            elseif ($action==='hapus') $presenter->hapusKandidat((int)($_POST['id']??0));
            redirectTo('kandidat');
        }
        if (($_GET['aksi']??'')==='form_tambah') $content=$presenter->tampilkanFormKandidat();
        elseif (($_GET['aksi']??'')==='form_ubah') $content=$presenter->tampilkanFormKandidat((int)($_GET['id']??0));
        else $content=$presenter->tampilkanKandidat();
    } else {
        $presenter = new PresenterLowongan(new TabelLowongan(), new ViewLowongan());
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $action=$_POST['aksi']??'';
            if($action==='tambah') $presenter->tambahLowongan(trim($_POST['namaPosisi']??''),trim($_POST['departemen']??''),trim($_POST['deskripsi']??''),$_POST['status']??'');
            elseif($action==='ubah') $presenter->ubahLowongan((int)($_POST['id']??0),trim($_POST['namaPosisi']??''),trim($_POST['departemen']??''),trim($_POST['deskripsi']??''),$_POST['status']??'');
            elseif($action==='hapus') $presenter->hapusLowongan((int)($_POST['id']??0));
            redirectTo('lowongan');
        }
        if(($_GET['aksi']??'')==='form_tambah') $content=$presenter->tampilkanFormLowongan();
        elseif(($_GET['aksi']??'')==='form_ubah') $content=$presenter->tampilkanFormLowongan((int)($_GET['id']??0));
        else $content=$presenter->tampilkanLowongan();
    }
    echo $content;
} catch (Throwable $e) {
    http_response_code(400);
    $safe=htmlspecialchars($e->getMessage(),ENT_QUOTES,'UTF-8');
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><link rel="stylesheet" href="assets/style.css"><title>Terjadi Kesalahan</title></head><body><main class="main"><div class="alert"><strong>Terjadi kesalahan:</strong> '.$safe.'</div><a class="button" href="index.php?modul='.htmlspecialchars($module,ENT_QUOTES,'UTF-8').'">Kembali ke daftar</a></main></body></html>';
}

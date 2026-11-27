<?php
$sessionPath = __DIR__ . '/.session';
if (!is_dir($sessionPath)) mkdir($sessionPath, 0777, true);
ini_set('session.save_path', $sessionPath);
session_start();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (!isset($_SESSION['barang'])) {
    $_SESSION['barang'] = [
        ['kode' => 'BRG001', 'nama' => 'Buku Tulis', 'kategori' => 'Alat Tulis', 'jumlah' => 25, 'kondisi' => 'Baik'],
        ['kode' => 'BRG002', 'nama' => 'Pulpen Hitam', 'kategori' => 'Alat Tulis', 'jumlah' => 40, 'kondisi' => 'Baik'],
        ['kode' => 'BRG003', 'nama' => 'Kertas A4', 'kategori' => 'Perlengkapan', 'jumlah' => 8, 'kondisi' => 'Perlu Dicek'],
    ];
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'simpan') {
        $kode = trim($_POST['kode'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $jumlah = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT);
        $kondisi = trim($_POST['kondisi'] ?? 'Baik');
        if ($kode !== '' && $nama !== '' && $kategori !== '' && $jumlah !== false && $jumlah >= 0) {
            $ada = false;
            foreach ($_SESSION['barang'] as &$row) {
                if ($row['kode'] === $kode) {
                    $row = compact('kode', 'nama', 'kategori', 'jumlah', 'kondisi');
                    $ada = true;
                    break;
                }
            }
            unset($row);
            if (!$ada) $_SESSION['barang'][] = compact('kode', 'nama', 'kategori', 'jumlah', 'kondisi');
            $pesan = $ada ? 'Data barang berhasil diperbarui.' : 'Barang berhasil ditambahkan.';
        } else {
            $pesan = 'Lengkapi data dengan benar sebelum menyimpan.';
        }
    } elseif ($aksi === 'hapus') {
        $kodeHapus = $_POST['kode'] ?? '';
        $_SESSION['barang'] = array_values(array_filter($_SESSION['barang'], fn($row) => $row['kode'] !== $kodeHapus));
        $pesan = 'Data barang berhasil dihapus.';
    }
}

$cari = trim($_GET['cari'] ?? '');
$daftar = array_values(array_filter($_SESSION['barang'], function ($row) use ($cari) {
    return $cari === '' || stripos($row['kode'].' '.$row['nama'].' '.$row['kategori'], $cari) !== false;
}));
$totalJenis = count($_SESSION['barang']);
$totalStok = array_sum(array_column($_SESSION['barang'], 'jumlah'));
$stokMenipis = count(array_filter($_SESSION['barang'], fn($row) => $row['jumlah'] < 10));
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Inventaris Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar"><div class="brand"><span class="brand-icon">SI</span><div><strong>Inventaris Barang</strong><small>Pencatatan barang sederhana</small></div></div><div class="student">Allif Cahyo Ramadhan <span>NIM 17242001</span></div></header>
<main class="page">
    <section class="welcome"><div><p class="eyebrow">HALAMAN UTAMA</p><h1>Data Inventaris</h1><p class="muted">Catat dan periksa jumlah barang yang tersedia.</p></div><span class="date-label">Pemrograman Web 1</span></section>
    <?php if ($pesan): ?><div class="notice"><?=e($pesan)?></div><?php endif; ?>
    <section class="stats" aria-label="Ringkasan inventaris">
        <article class="stat-card"><span class="stat-label">Jenis Barang</span><strong><?=e($totalJenis)?></strong><small>barang tercatat</small></article>
        <article class="stat-card"><span class="stat-label">Total Stok</span><strong><?=e($totalStok)?></strong><small>unit barang</small></article>
        <article class="stat-card"><span class="stat-label">Stok Menipis</span><strong><?=e($stokMenipis)?></strong><small>kurang dari 10 unit</small></article>
    </section>
    <section class="panel">
        <div class="panel-heading"><div><h2>Daftar Barang</h2><p class="muted">Gunakan kolom cari untuk menyaring data.</p></div><form method="GET" class="search"><label class="sr-only" for="cari">Cari barang</label><input id="cari" type="search" name="cari" value="<?=e($cari)?>" placeholder="Cari nama atau kode..."><button type="submit" class="button button-outline">Cari</button></form></div>
        <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th><th>Aksi</th></tr></thead><tbody>
        <?php if (!$daftar): ?><tr><td colspan="6" class="empty">Data barang tidak ditemukan.</td></tr><?php endif; ?>
        <?php foreach ($daftar as $item): ?><tr><td class="code"><?=e($item['kode'])?></td><td class="item-name"><?=e($item['nama'])?></td><td><?=e($item['kategori'])?></td><td><?=e($item['jumlah'])?> unit</td><td><span class="badge <?= $item['jumlah'] < 10 ? 'badge-warn' : 'badge-ok' ?>"><?=e($item['kondisi'])?></span></td><td><div class="actions"><button class="text-button edit-button" type="button" data-item='<?=e(json_encode($item, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP))?>'>Edit</button><form method="POST" onsubmit="return confirm('Hapus barang ini?')"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="kode" value="<?=e($item['kode'])?>"><button class="text-button delete-button" type="submit">Hapus</button></form></div></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </section>
    <section class="panel form-panel" id="form-barang"><div class="panel-heading"><div><h2 id="form-title">Tambah Barang</h2><p class="muted">Isi form berikut untuk menyimpan data barang.</p></div><span class="method-tag">FORM · POST</span></div>
        <form method="POST" class="item-form" id="barang-form"><input type="hidden" name="aksi" value="simpan"><div class="form-grid">
            <div class="field"><label for="kode">Kode Barang</label><input id="kode" name="kode" type="text" placeholder="Contoh: BRG004" required></div>
            <div class="field"><label for="nama">Nama Barang</label><input id="nama" name="nama" type="text" placeholder="Nama barang" required></div>
            <div class="field"><label for="kategori">Kategori</label><select id="kategori" name="kategori" required><option value="">Pilih kategori</option><option>Alat Tulis</option><option>Perlengkapan</option><option>Elektronik</option><option>Lainnya</option></select></div>
            <div class="field"><label for="jumlah">Jumlah</label><input id="jumlah" name="jumlah" type="number" min="0" placeholder="0" required></div>
            <div class="field"><label for="kondisi">Kondisi</label><select id="kondisi" name="kondisi"><option>Baik</option><option>Perlu Dicek</option><option>Rusak</option></select></div>
        </div><div class="form-actions"><button class="button button-primary" type="submit">Simpan Barang</button><button class="button button-light" type="reset" id="reset-button">Kosongkan</button></div></form>
    </section>
    <footer>Praktik form GET dan POST · Pemrograman Web 1</footer>
</main>
<script src="script.js"></script>
</body></html>

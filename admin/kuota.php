<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Tambah kuota satuan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kuota'])) {
    $tanggal_ambil = escape($_POST['tanggal_ambil']);
    $tanggal_kembali = escape($_POST['tanggal_kembali']);
    $paket_id = intval($_POST['paket_id']);
    $kuota_total = max(1, intval($_POST['kuota_total']));

    $check = "SELECT id FROM kuota WHERE tanggal_ambil = '$tanggal_ambil' AND paket_id = $paket_id";
    if (count_rows($check) > 0) {
        query("UPDATE kuota SET tanggal_kembali = '$tanggal_kembali', kuota_total = $kuota_total WHERE tanggal_ambil = '$tanggal_ambil' AND paket_id = $paket_id");
        set_flash('success', 'Kuota untuk tanggal dan paket tersebut berhasil diperbarui!');
    } else {
        $query = "INSERT INTO kuota (tanggal_ambil, tanggal_kembali, paket_id, kuota_total, kuota_terpakai) 
                  VALUES ('$tanggal_ambil', '$tanggal_kembali', $paket_id, $kuota_total, 0)";
        if (query($query)) {
            set_flash('success', 'Jadwal kuota baru berhasil ditambahkan!');
        } else {
            set_flash('error', 'Gagal menambahkan jadwal kuota.');
        }
    }
    redirect('kuota.php');
}

// Hapus kuota
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    if (query("DELETE FROM kuota WHERE id = $id")) {
        set_flash('success', 'Data kuota berhasil dihapus!');
    } else {
        set_flash('error', 'Gagal menghapus kuota.');
    }
    redirect('kuota.php');
}

$filter_paket = isset($_GET['paket_id']) ? intval($_GET['paket_id']) : 0;
$filter_bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : 0;

$where = "1=1";
if ($filter_paket > 0) {
    $where .= " AND k.paket_id = $filter_paket";
}
if ($filter_bulan > 0) {
    $where .= " AND MONTH(k.tanggal_ambil) = $filter_bulan";
}

$kuota_list = fetch_all("SELECT k.*, p.nama_paket 
                         FROM kuota k 
                         JOIN paket p ON k.paket_id = p.id 
                         WHERE $where
                         ORDER BY k.tanggal_ambil DESC, p.id ASC
                         LIMIT 120");

$paket_list = fetch_all("SELECT * FROM paket ORDER BY id ASC");
$admin_page = 'kuota';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal & Kuota — Admin Rimba Rent</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <span class="tvk-badge-blue">Manajemen Inventori</span>
                <h1>Kelola Jadwal & Kuota Paket Camping</h1>
            </div>
        </div>

        <?php display_flash(); ?>

        <!-- FORM TAMBAH / UPDATE KUOTA -->
        <div class="tvk-surface-box" style="margin-bottom: 24px;">
            <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 14px;">Tambah / Setel Kuota Harian</h2>
            <form method="POST">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; align-items: end;">
                    <div class="tvk-form-group" style="margin-bottom: 0;">
                        <label for="k_paket">Pilih Paket</label>
                        <select id="k_paket" name="paket_id" required>
                            <option value="">-- Pilih Paket --</option>
                            <?php foreach ($paket_list as $paket): ?>
                                <option value="<?= $paket['id'] ?>"><?= htmlspecialchars($paket['nama_paket']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="tvk-form-group" style="margin-bottom: 0;">
                        <label for="k_ambil">Tanggal Ambil</label>
                        <input type="date" id="k_ambil" name="tanggal_ambil" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="tvk-form-group" style="margin-bottom: 0;">
                        <label for="k_kembali">Tanggal Kembali</label>
                        <input type="date" id="k_kembali" name="tanggal_kembali" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
                    </div>

                    <div class="tvk-form-group" style="margin-bottom: 0;">
                        <label for="k_total">Kuota Total (Unit)</label>
                        <input type="number" id="k_total" name="kuota_total" min="1" value="12" required>
                    </div>

                    <div>
                        <button type="submit" name="tambah_kuota" class="tvk-btn tvk-btn-orange" style="width: 100%;">
                            Simpan Kuota
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- TABEL DAFTAR KUOTA -->
        <div class="tvk-surface-box">
            <div class="tvk-section-head" style="margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 18px; font-weight: 800;">Daftar Kuota Ketersediaan</h2>
                    <p style="font-size: 13px; color: var(--text-secondary);">Menampilkan jadwal ketersediaan paket camping.</p>
                </div>

                <!-- Filter Paket & Bulan -->
                <form method="GET" style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <select name="paket_id" class="tvk-input-control" style="width: auto; padding: 7px 12px; font-size: 13px;" onchange="this.form.submit()">
                        <option value="0">Semua Paket</option>
                        <?php foreach ($paket_list as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $filter_paket === (int)$p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nama_paket']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="bulan" class="tvk-input-control" style="width: auto; padding: 7px 12px; font-size: 13px;" onchange="this.form.submit()">
                        <option value="0">Semua Bulan</option>
                        <?php
                        $bln = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                        foreach ($bln as $idx => $nm):
                        ?>
                            <option value="<?= $idx ?>" <?= $filter_bulan === $idx ? 'selected' : '' ?>><?= $nm ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <?php if (count($kuota_list) > 0): ?>
                <div tabindex="0" role="region" aria-labelledby="admin-kuota-caption" class="table-wrapper">
                    <table class="tvk-table">
                        <caption id="admin-kuota-caption" style="display:none;">Daftar Kuota</caption>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Paket</th>
                                <th>Tanggal Ambil</th>
                                <th>Tanggal Kembali</th>
                                <th>Kuota Total</th>
                                <th>Terpakai</th>
                                <th>Sisa Kuota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kuota_list as $kuota): 
                                $sisa = max(0, (int)$kuota['kuota_total'] - (int)$kuota['kuota_terpakai']);
                            ?>
                            <tr>
                                <td>#<?= $kuota['id'] ?></td>
                                <th><?= htmlspecialchars($kuota['nama_paket']) ?></th>
                                <td><?= tanggal_indo($kuota['tanggal_ambil']) ?></td>
                                <td><?= tanggal_indo($kuota['tanggal_kembali']) ?></td>
                                <td><strong><?= $kuota['kuota_total'] ?></strong></td>
                                <td style="color: var(--primary-orange); font-weight: 700;"><?= $kuota['kuota_terpakai'] ?></td>
                                <td>
                                    <span class="tvk-badge-status <?= $sisa > 3 ? 'tvk-status-success' : 'tvk-status-danger' ?>">
                                        <?= $sisa ?> Tersisa
                                    </span>
                                </td>
                                <td>
                                    <a href="kuota.php?hapus=<?= (int)$kuota['id'] ?>"
                                       onclick="return confirm('Hapus jadwal kuota ini?')"
                                       class="tvk-btn tvk-btn-danger tvk-btn-sm">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; color: var(--text-secondary);">Belum ada data kuota untuk filter yang dipilih.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="../assets/js/script.js?v=6.0"></script>
</body>
</html>

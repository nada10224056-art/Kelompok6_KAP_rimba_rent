<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$settings = get_interface_settings();

// 1. Tambah Paket Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_paket'])) {
    $nama_paket = escape(clean_input($_POST['nama_paket'] ?? ''));
    $harga = floatval($_POST['harga'] ?? 0);
    $deskripsi = escape(clean_input($_POST['deskripsi'] ?? ''));
    $foto_file = 'paket-b.svg';

    if (isset($_FILES['foto_paket']) && $_FILES['foto_paket']['error'] === 0) {
        $uploaded = upload_file($_FILES['foto_paket'], 'paket');
        if ($uploaded) {
            $foto_file = $uploaded;
        }
    }

    if ($nama_paket && $harga > 0) {
        $ins = query("INSERT INTO paket (nama_paket, harga, deskripsi, foto_paket) VALUES ('$nama_paket', $harga, '$deskripsi', '$foto_file')");
        if ($ins) {
            set_flash('success', 'Paket baru "' . $nama_paket . '" berhasil ditambahkan ke katalog!');
        } else {
            set_flash('error', 'Gagal menambahkan paket baru.');
        }
    }
    redirect('interface.php');
}

// 2. Update Paket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_paket'])) {
    $paket_id = intval($_POST['paket_id']);
    $nama_paket = escape(clean_input($_POST['nama_paket'] ?? ''));
    $harga = floatval($_POST['harga'] ?? 0);
    $deskripsi = escape(clean_input($_POST['deskripsi'] ?? ''));

    $foto_update = "";
    if (isset($_FILES['foto_paket']) && $_FILES['foto_paket']['error'] === 0) {
        $foto_file = upload_file($_FILES['foto_paket'], 'paket');
        if ($foto_file) {
            $foto_update = ", foto_paket = '$foto_file'";
        }
    }

    $query = "UPDATE paket SET nama_paket = '$nama_paket', harga = $harga, deskripsi = '$deskripsi' $foto_update WHERE id = $paket_id";
    if (query($query)) {
        set_flash('success', 'Data "' . $nama_paket . '" berhasil diperbarui!');
    } else {
        set_flash('error', 'Gagal memperbarui paket.');
    }
    redirect('interface.php');
}

// 3. Hapus Paket
if (isset($_GET['hapus_paket'])) {
    $pid = intval($_GET['hapus_paket']);
    $used = count_rows("SELECT id FROM orders WHERE paket_id = $pid");
    if ($used > 0) {
        set_flash('warning', 'Paket tidak dapat dihapus karena memiliki riwayat transaksi di tabel pesanan.');
    } else {
        query("DELETE FROM kuota WHERE paket_id = $pid");
        if (query("DELETE FROM paket WHERE id = $pid")) {
            set_flash('success', 'Paket berhasil dihapus dari katalog.');
        }
    }
    redirect('interface.php');
}

// 4. Update Pengaturan Umum Website
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_interface'])) {
    $nama_perusahaan = escape(clean_input($_POST['nama_perusahaan'] ?? 'Rimba Rent'));
    $alamat_perusahaan = escape(clean_input($_POST['alamat_perusahaan'] ?? ''));
    $warna_tema = escape($_POST['warna_tema'] ?? '#0194F3');
    $deskripsi_perusahaan = escape(clean_input($_POST['deskripsi_perusahaan'] ?? ''));
    $peraturan_sewa = escape(clean_input($_POST['peraturan_sewa'] ?? ''));

    $logo_update = "";
    if (isset($_FILES['logo_perusahaan']) && $_FILES['logo_perusahaan']['error'] === 0) {
        $logo_file = upload_file($_FILES['logo_perusahaan'], 'logos');
        if ($logo_file) {
            $logo_update = ", logo_perusahaan = '$logo_file'";
        }
    }

    $bg_update = "";
    if (isset($_FILES['background_home']) && $_FILES['background_home']['error'] === 0) {
        $bg_file = upload_file($_FILES['background_home'], 'backgrounds');
        if ($bg_file) {
            $bg_update = ", background_home = '$bg_file'";
        }
    }

    $query = "UPDATE interface_settings SET 
              nama_perusahaan = '$nama_perusahaan',
              alamat_perusahaan = '$alamat_perusahaan',
              warna_tema = '$warna_tema',
              deskripsi_perusahaan = '$deskripsi_perusahaan',
              peraturan_sewa = '$peraturan_sewa'
              $logo_update
              $bg_update
              WHERE id = 1";

    if (query($query)) {
        set_flash('success', 'Pengaturan identitas website berhasil disimpan!');
    } else {
        set_flash('error', 'Gagal menyimpan pengaturan website.');
    }
    redirect('interface.php');
}

$paket_list = fetch_all("SELECT * FROM paket ORDER BY id ASC");
$admin_page = 'interface';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Paket & Pengaturan Web — Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <span class="tvk-badge-blue">Katalog & CMS</span>
                <h1>Kelola Katalog Paket & Identitas Website</h1>
            </div>
            <button type="button" class="tvk-btn tvk-btn-orange" onclick="openModalById('add-paket-dialog')">
                + Tambah Paket Camping Baru
            </button>
        </div>

        <?php display_flash(); ?>

        <!-- BAGIAN 1: KATALOG PAKET -->
        <div class="tvk-surface-box" style="margin-bottom: 28px;">
            <div class="tvk-section-head" style="margin-bottom: 18px;">
                <div>
                    <h2 style="font-size: 19px; font-weight: 800;">Daftar Katalog Paket Camping (<?= count($paket_list) ?> Paket)</h2>
                    <p style="font-size: 13px; color: var(--text-secondary);">Ubah nama, harga harian, daftar alat, atau unggah foto baru untuk setiap paket.</p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 20px;">
                <?php foreach ($paket_list as $paket): 
                    $img_url = get_paket_image_url($paket['foto_paket'] ?? '', '../');
                ?>
                <div style="border: 1px solid var(--border-color); border-radius: var(--radius-md); overflow: hidden; background: var(--bg-light); display: flex; flex-direction: column;">
                    <div style="height: 165px; background: var(--navy-blue); position: relative;">
                        <img src="<?= htmlspecialchars($img_url) ?>" alt="<?= htmlspecialchars($paket['nama_paket']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <span class="tvk-thumb-badge-left">ID #<?= $paket['id'] ?></span>
                        <a href="interface.php?hapus_paket=<?= (int)$paket['id'] ?>"
                           onclick="return confirm('Hapus <?= htmlspecialchars($paket['nama_paket']) ?>?')"
                           class="tvk-btn tvk-btn-danger tvk-btn-sm"
                           style="position: absolute; top: 10px; right: 10px;">
                            Hapus Paket
                        </a>
                    </div>

                    <form method="POST" enctype="multipart/form-data" style="padding: 16px; display: flex; flex-direction: column; flex: 1;">
                        <input type="hidden" name="paket_id" value="<?= $paket['id'] ?>">

                        <div class="tvk-form-group" style="margin-bottom: 10px;">
                            <label>Nama Paket</label>
                            <input type="text" name="nama_paket" value="<?= htmlspecialchars($paket['nama_paket']) ?>" required>
                        </div>

                        <div class="tvk-form-group" style="margin-bottom: 10px;">
                            <label>Harga Sewa / Hari (Rp)</label>
                            <input type="number" name="harga" value="<?= (float)$paket['harga'] ?>" required>
                        </div>

                        <div class="tvk-form-group" style="margin-bottom: 10px;">
                            <label>Deskripsi & Fasilitas Alat</label>
                            <textarea name="deskripsi" rows="3" required><?= htmlspecialchars($paket['deskripsi']) ?></textarea>
                        </div>

                        <div class="tvk-form-group" style="margin-bottom: 14px;">
                            <label>Ganti Foto Paket (Opsional)</label>
                            <input type="file" name="foto_paket" accept="image/*" style="font-size: 12px; padding: 8px;">
                        </div>

                        <button type="submit" name="update_paket" class="tvk-btn tvk-btn-primary tvk-btn-sm" style="width: 100%; margin-top: auto;">
                            Simpan Perubahan <?= htmlspecialchars($paket['nama_paket']) ?>
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- BAGIAN 2: PENGATURAN UMUM WEBSITE -->
        <div class="tvk-surface-box">
            <h2 style="font-size: 19px; font-weight: 800; margin-bottom: 6px;">Pengaturan Profil Perusahaan & Hero Banner</h2>
            <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 20px;">
                Informasi ini ditampilkan pada Header, Hero Section, Halaman Tentang Kami, dan Footer.
            </p>

            <form method="POST" enctype="multipart/form-data">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                    <div class="tvk-form-group">
                        <label>Nama Perusahaan / Brand</label>
                        <input type="text" name="nama_perusahaan" value="<?= htmlspecialchars($settings['nama_perusahaan']) ?>" required>
                    </div>

                    <div class="tvk-form-group">
                        <label>Warna Identitas Brand</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="color" name="warna_tema" value="<?= htmlspecialchars($settings['warna_tema'] ?: '#0194F3') ?>" style="width: 70px; height: 44px; padding: 4px;">
                            <input type="text" value="<?= htmlspecialchars($settings['warna_tema'] ?: '#0194F3') ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="tvk-form-group">
                    <label>Alamat Basecamp / Kantor</label>
                    <input type="text" name="alamat_perusahaan" value="<?= htmlspecialchars($settings['alamat_perusahaan']) ?>" required>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                    <div class="tvk-form-group">
                        <label>Logo Brand (Opsional)</label>
                        <?php $logo_preview = get_logo_image_url($settings['logo_perusahaan'] ?? '', '../'); ?>
                        <?php if ($logo_preview): ?>
                            <img src="<?= htmlspecialchars($logo_preview) ?>" alt="Logo" style="width: 72px; height: 72px; object-fit: cover; border-radius: 10px; margin-bottom: 8px; border: 1px solid var(--border-color);">
                        <?php endif; ?>
                        <input type="file" name="logo_perusahaan" accept="image/*">
                    </div>

                    <div class="tvk-form-group">
                        <label>Foto Background Hero & Tentang Kami</label>
                        <?php $bg_preview = get_bg_image_url($settings['background_home'] ?? '', '../'); ?>
                        <?php if ($bg_preview): ?>
                            <img src="<?= htmlspecialchars($bg_preview) ?>" alt="Background" style="width: 100%; max-width: 280px; height: 90px; object-fit: cover; border-radius: 8px; margin-bottom: 8px; border: 1px solid var(--border-color);">
                        <?php endif; ?>
                        <input type="file" name="background_home" accept="image/*">
                    </div>
                </div>

                <div class="tvk-form-group">
                    <label>Deskripsi Tentang Perusahaan</label>
                    <textarea name="deskripsi_perusahaan" rows="3" required><?= htmlspecialchars($settings['deskripsi_perusahaan']) ?></textarea>
                </div>

                <div class="tvk-form-group">
                    <label>Peraturan & Ketentuan Sewa Alat (Pisahkan tiap poin dengan baris baru)</label>
                    <textarea name="peraturan_sewa" rows="6" required><?= htmlspecialchars($settings['peraturan_sewa']) ?></textarea>
                </div>

                <button type="submit" name="update_interface" class="tvk-btn tvk-btn-orange tvk-btn-lg">
                    Simpan Pengaturan Website
                </button>
            </form>
        </div>
    </main>
</div>

<!-- MODAL TAMBAH PAKET BARU -->
<dialog id="add-paket-dialog" class="tvk-dialog" closedby="any" aria-labelledby="add-paket-title">
    <div class="tvk-dialog-header">
        <div>
            <span class="tvk-badge-blue">Katalog Baru</span>
            <h2 id="add-paket-title">Tambah Paket Camping Baru</h2>
        </div>
        <button type="button" class="tvk-dialog-close" onclick="closeModalById('add-paket-dialog')" aria-label="Tutup">✕</button>
    </div>
    <div class="tvk-dialog-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="tvk-form-group">
                <label for="new_nama">Nama Paket</label>
                <input type="text" id="new_nama" name="nama_paket" placeholder="Contoh: Paket I" required autofocus>
            </div>
            <div class="tvk-form-group">
                <label for="new_harga">Harga Sewa / Hari (Rp)</label>
                <input type="number" id="new_harga" name="harga" placeholder="250000" min="10000" required>
            </div>
            <div class="tvk-form-group">
                <label for="new_desc">Deskripsi & Daftar Perlengkapan</label>
                <textarea id="new_desc" name="deskripsi" rows="4" required placeholder="Paket spesial untuk 4 orang. Termasuk: 1x Tenda Dome 4P, 4x Sleeping Bag, 4x Matras, 1x Kompor + Gas, 1x Nesting Set."></textarea>
            </div>
            <div class="tvk-form-group">
                <label for="new_foto">Foto Paket (Opsional)</label>
                <input type="file" id="new_foto" name="foto_paket" accept="image/*">
            </div>
            <div class="tvk-dialog-actions">
                <button type="button" class="tvk-btn tvk-btn-ghost" onclick="closeModalById('add-paket-dialog')">Batal</button>
                <button type="submit" name="tambah_paket" class="tvk-btn tvk-btn-orange">Tambahkan Paket</button>
            </div>
        </form>
    </div>
</dialog>

<script src="../assets/js/script.js?v=6.0"></script>
</body>
</html>

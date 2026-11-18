<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Tandai pesan sudah dibaca
if (isset($_GET['baca'])) {
    $pid = intval($_GET['baca']);
    query("UPDATE pesan SET status = 'Sudah Dibaca' WHERE id = $pid");
    set_flash('success', 'Pesan ditandai sebagai Sudah Dibaca.');
    redirect('pesan.php');
}

// Tandai semua sudah dibaca
if (isset($_GET['baca_semua'])) {
    query("UPDATE pesan SET status = 'Sudah Dibaca'");
    set_flash('success', 'Seluruh pesan telah ditandai sebagai Sudah Dibaca.');
    redirect('pesan.php');
}

// Hapus pesan
if (isset($_GET['hapus'])) {
    $pid = intval($_GET['hapus']);
    query("DELETE FROM pesan WHERE id = $pid");
    set_flash('success', 'Pesan berhasil dihapus.');
    redirect('pesan.php');
}

$pesan_list = fetch_all("SELECT * FROM pesan ORDER BY created_at DESC");
$admin_page = 'pesan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kotak Masuk Pesan — Admin Rimba Rent</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <span class="tvk-badge-blue">Pusat Bantuan Pelanggan</span>
                <h1>Kotak Masuk Pesan & Pertanyaan (<?= count($pesan_list) ?>)</h1>
            </div>
            <?php if (count($pesan_list) > 0): ?>
                <a href="pesan.php?baca_semua=1" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm">
                    ✓ Tandai Semua Sudah Dibaca
                </a>
            <?php endif; ?>
        </div>

        <?php display_flash(); ?>

        <div class="tvk-surface-box">
            <?php if (count($pesan_list) > 0): ?>
                <div style="display: grid; gap: 16px;">
                    <?php foreach ($pesan_list as $pesan): 
                        $unread = ($pesan['status'] ?? 'Belum Dibaca') === 'Belum Dibaca';
                    ?>
                    <article style="border: 1.5px solid <?= $unread ? 'var(--primary-blue)' : 'var(--border-color)' ?>; background: <?= $unread ? 'var(--primary-blue-light)' : 'var(--surface-white)' ?>; padding: 20px; border-radius: var(--radius-md);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 10px;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <h3 style="font-size: 16px; font-weight: 800; color: var(--text-primary);">
                                        <?= htmlspecialchars($pesan['nama']) ?>
                                    </h3>
                                    <?php if ($unread): ?>
                                        <span class="tvk-strip-badge">BARU</span>
                                    <?php else: ?>
                                        <span class="tvk-badge-status tvk-status-success" style="font-size:11px; padding:2px 8px;">Sudah Dibaca</span>
                                    <?php endif; ?>
                                </div>
                                <a href="mailto:<?= htmlspecialchars($pesan['email']) ?>" style="font-size: 13px; color: var(--primary-blue);">
                                    <?= htmlspecialchars($pesan['email']) ?>
                                </a>
                            </div>

                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span style="font-size: 12px; color: var(--text-secondary);">
                                    <?= date('d M Y, H:i', strtotime($pesan['created_at'])) ?>
                                </span>
                                <?php if ($unread): ?>
                                    <a href="pesan.php?baca=<?= (int)$pesan['id'] ?>" class="tvk-btn tvk-btn-primary tvk-btn-sm">
                                        Tandai Dibaca
                                    </a>
                                <?php endif; ?>
                                <a href="mailto:<?= htmlspecialchars($pesan['email']) ?>?subject=Balasan%20Rimba%20Rent" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm">
                                    Balas Email
                                </a>
                                <a href="pesan.php?hapus=<?= (int)$pesan['id'] ?>"
                                   onclick="return confirm('Hapus pesan dari <?= htmlspecialchars($pesan['nama']) ?>?')"
                                   class="tvk-btn tvk-btn-danger tvk-btn-sm">
                                    Hapus
                                </a>
                            </div>
                        </div>

                        <p style="font-size: 14px; color: var(--text-primary); line-height: 1.65; background: rgba(255,255,255,0.75); padding: 12px 14px; border-radius: var(--radius-sm); border: 1px solid var(--border-subtle);">
                            <?= nl2br(htmlspecialchars($pesan['pesan'])) ?>
                        </p>
                    </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 48px; color: var(--text-secondary);">Belum ada pesan masuk dari pengunjung.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="../assets/js/script.js?v=6.0"></script>
</body>
</html>

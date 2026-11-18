<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Hapus user jika belum punya pesanan
if (isset($_GET['hapus'])) {
    $uid = intval($_GET['hapus']);
    $has_orders = count_rows("SELECT id FROM orders WHERE user_id = $uid");
    if ($has_orders > 0) {
        set_flash('warning', 'Member ini memiliki riwayat pesanan aktif dan tidak dapat dihapus.');
    } else {
        if (query("DELETE FROM users WHERE id = $uid")) {
            set_flash('success', 'Data member berhasil dihapus.');
        }
    }
    redirect('users.php');
}

$users = fetch_all("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS total_orders 
                    FROM users u 
                    ORDER BY u.created_at DESC");

$admin_page = 'users';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Member — Admin Rimba Rent</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <span class="tvk-badge-blue">Direktori Penyewa</span>
                <h1>Kelola Data Member (<?= count($users) ?> Terdaftar)</h1>
            </div>
        </div>

        <?php display_flash(); ?>

        <div class="tvk-surface-box">
            <?php if (count($users) > 0): ?>
                <div tabindex="0" role="region" aria-labelledby="users-caption" class="table-wrapper">
                    <table class="tvk-table">
                        <caption id="users-caption">Daftar Member Penyewa Alat Camping</caption>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Lengkap</th>
                                <th>Kontak & Email</th>
                                <th>Identitas Jaminan</th>
                                <th>Alamat Domisili</th>
                                <th>Total Order</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td>#<?= $u['id'] ?></td>
                                <th>
                                    <strong><?= htmlspecialchars($u['nama_lengkap']) ?></strong><br>
                                    <small style="color: var(--text-secondary); font-weight: 500;"><?= htmlspecialchars($u['jenis_kelamin']) ?></small>
                                </th>
                                <td>
                                    <?= htmlspecialchars($u['email']) ?><br>
                                    <small style="color: var(--text-secondary);"><?= htmlspecialchars($u['no_hp']) ?></small>
                                </td>
                                <td>
                                    <span class="tvk-badge-blue"><?= htmlspecialchars($u['jenis_identitas']) ?></span>
                                    <div style="font-family: monospace; font-size: 12px; margin-top: 3px;"><?= htmlspecialchars($u['no_identitas']) ?></div>
                                </td>
                                <td style="font-size: 13px; color: var(--text-secondary);">
                                    <?= htmlspecialchars($u['alamat']) ?>
                                </td>
                                <td>
                                    <span class="tvk-badge-status tvk-status-success"><?= (int)$u['total_orders'] ?> Pesanan</span>
                                </td>
                                <td style="font-size: 12px; color: var(--text-secondary);">
                                    <?= date('d M Y', strtotime($u['created_at'])) ?>
                                </td>
                                <td>
                                    <?php if ((int)$u['total_orders'] === 0): ?>
                                        <a href="users.php?hapus=<?= (int)$u['id'] ?>"
                                           onclick="return confirm('Hapus member <?= htmlspecialchars($u['nama_lengkap']) ?>?')"
                                           class="tvk-btn tvk-btn-danger tvk-btn-sm">
                                            Hapus
                                        </a>
                                    <?php else: ?>
                                        <span style="font-size: 11px; color: var(--text-muted);">Member Aktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 48px; color: var(--text-secondary);">Belum ada member terdaftar.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="../assets/js/script.js?v=6.0"></script>
</body>
</html>

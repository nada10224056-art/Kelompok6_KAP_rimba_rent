<?php
/**
 * Shared Admin Sidebar Component (Clean SVG Icons)
 */
if (!isset($admin_page)) {
    $admin_page = 'dashboard';
}
$pending_orders_badge = count_rows("SELECT id FROM orders WHERE status_pembayaran = 'Menunggu Verifikasi'");
$unread_pesan_badge = count_rows("SELECT id FROM pesan WHERE status = 'Belum Dibaca'");
$admin_info = isset($_SESSION['admin_id']) ? get_admin_data($_SESSION['admin_id']) : null;
?>
<aside class="admin-sidebar">
    <div class="admin-header">
        <span class="admin-brand-badge" aria-hidden="true"><?= tvk_icon('tent', 20) ?></span>
        <div>
            <h3>Rimba Rent</h3>
            <p>Partner Control Center • <?= htmlspecialchars($admin_info['nama_lengkap'] ?? 'Admin') ?></p>
        </div>
    </div>

    <ul class="admin-menu">
        <li>
            <a href="index.php" <?= $admin_page === 'dashboard' ? 'aria-current="page" class="active"' : '' ?>>
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('grid', 17) ?> Dashboard Utama</span>
            </a>
        </li>
        <li>
            <a href="orders.php" <?= $admin_page === 'orders' ? 'aria-current="page" class="active"' : '' ?>>
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('ticket', 17) ?> Kelola Pesanan</span>
                <?php if ($pending_orders_badge > 0): ?>
                    <span class="tvk-strip-badge"><?= $pending_orders_badge ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <a href="kuota.php" <?= $admin_page === 'kuota' ? 'aria-current="page" class="active"' : '' ?>>
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('calendar', 17) ?> Jadwal & Kuota</span>
            </a>
        </li>
        <li>
            <a href="interface.php" <?= $admin_page === 'interface' ? 'aria-current="page" class="active"' : '' ?>>
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('settings', 17) ?> Katalog Paket & Web</span>
            </a>
        </li>
        <li>
            <a href="laporan.php" <?= $admin_page === 'laporan' ? 'aria-current="page" class="active"' : '' ?>>
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('chart', 17) ?> Laporan Keuangan</span>
            </a>
        </li>
        <li>
            <a href="users.php" <?= $admin_page === 'users' ? 'aria-current="page" class="active"' : '' ?>>
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('users', 17) ?> Data Member</span>
            </a>
        </li>
        <li>
            <a href="pesan.php" <?= $admin_page === 'pesan' ? 'aria-current="page" class="active"' : '' ?>>
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('chat', 17) ?> Kotak Masuk Pesan</span>
                <?php if ($unread_pesan_badge > 0): ?>
                    <span class="tvk-strip-badge"><?= $unread_pesan_badge ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li style="margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.1);">
            <a href="../index.php" target="_blank">
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('external', 17) ?> Website Publik</span>
            </a>
        </li>
        <li>
            <a href="logout.php" style="color: #FCA5A5;">
                <span style="display:inline-flex; align-items:center; gap:10px;"><?= tvk_icon('logout', 17) ?> Keluar (Logout)</span>
            </a>
        </li>
    </ul>
</aside>

<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$admin = get_admin_data($_SESSION['admin_id']);
$settings = get_interface_settings();

// Statistik utama
$total_orders = count_rows("SELECT id FROM orders");
$total_users = count_rows("SELECT id FROM users");
$total_pending = count_rows("SELECT id FROM orders WHERE status_pembayaran = 'Menunggu Verifikasi'");
$total_lunas = count_rows("SELECT id FROM orders WHERE status_pembayaran = 'Lunas'");
$rev_row = fetch_single("SELECT COALESCE(SUM(total_harga), 0) AS total_rev FROM orders WHERE status_pembayaran = 'Lunas'");
$total_revenue = (float)($rev_row['total_rev'] ?? 0);

// Pesanan terbaru
$recent_orders = fetch_all("SELECT o.*, u.nama_lengkap, p.nama_paket 
                            FROM orders o 
                            JOIN users u ON o.user_id = u.id 
                            JOIN paket p ON o.paket_id = p.id 
                            ORDER BY o.created_at DESC 
                            LIMIT 10");

$admin_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <span class="tvk-badge-blue">Ringkasan Operasional</span>
                <h1>Dashboard Partner <?= htmlspecialchars($settings['nama_perusahaan']) ?></h1>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="interface.php" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm">Kelola Paket & Gambar</a>
                <a href="orders.php" class="tvk-btn tvk-btn-orange tvk-btn-sm">Verifikasi Pesanan</a>
            </div>
        </div>

        <?php display_flash(); ?>

        <!-- KPI STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card green">
                <span class="stat-label">Total Pendapatan (Lunas)</span>
                <h3 style="color: var(--status-green);"><?= rupiah($total_revenue) ?></h3>
                <a href="laporan.php" style="font-size: 13px; font-weight: 700;">Lihat Laporan Keuangan →</a>
            </div>

            <div class="stat-card">
                <span class="stat-label">Total Booking Masuk</span>
                <h3><?= $total_orders ?> <small style="font-size: 14px; font-weight: 600; color: var(--text-secondary);">Transaksi</small></h3>
                <a href="orders.php" style="font-size: 13px; font-weight: 700;">Kelola Semua Order →</a>
            </div>

            <div class="stat-card yellow">
                <span class="stat-label">Menunggu Verifikasi</span>
                <h3 style="color: var(--status-yellow);"><?= $total_pending ?> <small style="font-size: 14px; font-weight: 600; color: var(--text-secondary);">Order</small></h3>
                <a href="orders.php?status=Menunggu+Verifikasi" style="font-size: 13px; font-weight: 700;">Verifikasi Sekarang →</a>
            </div>

            <div class="stat-card orange">
                <span class="stat-label">Member Terdaftar</span>
                <h3><?= $total_users ?> <small style="font-size: 14px; font-weight: 600; color: var(--text-secondary);">Penyewa</small></h3>
                <a href="users.php" style="font-size: 13px; font-weight: 700;">Lihat Direktori Member →</a>
            </div>
        </div>

        <!-- TABEL PESANAN TERBARU -->
        <div class="tvk-surface-box">
            <div class="tvk-section-head" style="margin-bottom: 16px;">
                <div>
                    <h2 style="font-size: 18px; font-weight: 800;">Pesanan & Transaksi Terbaru</h2>
                    <p style="font-size: 13px; color: var(--text-secondary);">10 aktivitas pemesanan terakhir dari member.</p>
                </div>
                <a href="orders.php" class="tvk-btn tvk-btn-ghost tvk-btn-sm">Lihat Semua Pesanan →</a>
            </div>

            <?php if (count($recent_orders) > 0): ?>
                <div tabindex="0" role="region" aria-labelledby="recent-orders-caption" class="table-wrapper">
                    <table class="tvk-table">
                        <caption id="recent-orders-caption" style="display:none;">10 Pesanan Terbaru</caption>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Penyewa</th>
                                <th>Paket</th>
                                <th>Jadwal Sewa</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Waktu Order</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): 
                                $st = $order['status_pembayaran'];
                                $st_class = $st === 'Lunas' ? 'tvk-status-success' : ($st === 'Menunggu Verifikasi' ? 'tvk-status-warning' : 'tvk-status-danger');
                            ?>
                            <tr>
                                <th style="font-family: monospace; color: var(--primary-blue);">
                                    <?= htmlspecialchars($order['kode_booking']) ?>
                                </th>
                                <td><strong><?= htmlspecialchars($order['nama_lengkap']) ?></strong></td>
                                <td><?= htmlspecialchars($order['nama_paket']) ?></td>
                                <td style="font-size: 13px;">
                                    <?= date('d/m/Y', strtotime($order['tanggal_naik'])) ?> – <?= date('d/m/Y', strtotime($order['tanggal_turun'])) ?>
                                </td>
                                <td style="font-weight: 800; color: var(--primary-orange);">
                                    <?= rupiah($order['total_harga']) ?>
                                </td>
                                <td>
                                    <span class="tvk-badge-status <?= $st_class ?>"><?= htmlspecialchars($st) ?></span>
                                </td>
                                <td style="font-size: 12px; color: var(--text-secondary);">
                                    <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 32px; color: var(--text-secondary);">Belum ada transaksi pemesanan.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="../assets/js/script.js?v=6.0"></script>
</body>
</html>

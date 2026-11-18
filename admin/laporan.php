<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$settings = get_interface_settings();
$admin_data = get_admin_data($_SESSION['admin_id']);

$filter_status = isset($_GET['status']) ? clean_input($_GET['status']) : 'all';
$where = "1=1";
if (in_array($filter_status, ['Lunas', 'Menunggu Verifikasi', 'Belum Bayar', 'Dibatalkan'])) {
    $where .= " AND status_pembayaran = '" . escape($filter_status) . "'";
}

$laporan = fetch_all("SELECT * FROM laporan_orders WHERE $where");

$total_pendapatan_lunas = 0;
$total_pending_nilai = 0;
$total_batal_nilai = 0;
$all_rows = fetch_all("SELECT total_harga, status_pembayaran FROM laporan_orders");
foreach ($all_rows as $r) {
    if ($r['status_pembayaran'] === 'Lunas') {
        $total_pendapatan_lunas += (float)$r['total_harga'];
    } elseif ($r['status_pembayaran'] === 'Menunggu Verifikasi' || $r['status_pembayaran'] === 'Belum Bayar') {
        $total_pending_nilai += (float)$r['total_harga'];
    } else {
        $total_batal_nilai += (float)$r['total_harga'];
    }
}

$subtotal_ditampilkan = 0;
$subtotal_lunas_ditampilkan = 0;
foreach ($laporan as $row_item) {
    $subtotal_ditampilkan += (float)$row_item['total_harga'];
    if ($row_item['status_pembayaran'] === 'Lunas') {
        $subtotal_lunas_ditampilkan += (float)$row_item['total_harga'];
    }
}

$brand_word = strtolower(str_replace(' ', '', htmlspecialchars($settings['nama_perusahaan'] ?? 'rimbarent')));
$admin_page = 'laporan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan Resmi — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <!-- Toolbar Layar (Disembunyikan saat Print PDF) -->
        <div class="admin-topbar no-print">
            <div>
                <span class="tvk-badge-blue">Rekapitulasi Keuangan</span>
                <h1>Laporan Keuangan & Transaksi Penyewaan</h1>
            </div>
            <button type="button" class="tvk-btn tvk-btn-primary" onclick="window.print()">
                <?= tvk_icon('printer', 16) ?>
                <span>Cetak Laporan PDF Standar</span>
            </button>
        </div>

        <!-- Ringkasan KPI Keuangan di Layar -->
        <div class="stats-grid no-print">
            <div class="stat-card green">
                <span class="stat-label">Pendapatan Bersih (Lunas)</span>
                <h3 style="color: var(--status-green);"><?= rupiah($total_pendapatan_lunas) ?></h3>
                <span style="font-size: 12px; color: var(--text-secondary);">Transaksi yang telah diverifikasi lunas</span>
            </div>

            <div class="stat-card yellow">
                <span class="stat-label">Piutang / Menunggu Verifikasi</span>
                <h3 style="color: var(--status-yellow);"><?= rupiah($total_pending_nilai) ?></h3>
                <span style="font-size: 12px; color: var(--text-secondary);">Menunggu pelunasan / verifikasi bukti</span>
            </div>

            <div class="stat-card">
                <span class="stat-label">Jumlah Transaksi Ditampilkan</span>
                <h3><?= count($laporan) ?> <small style="font-size: 14px; color: var(--text-secondary);">Order</small></h3>
                <span style="font-size: 12px; color: var(--text-secondary);">Filter: <?= $filter_status === 'all' ? 'Semua Status' : htmlspecialchars($filter_status) ?></span>
            </div>
        </div>

        <!-- DOKUMEN LAPORAN KEUANGAN STANDAR PERUSAHAAN -->
        <div class="tvk-surface-box tvk-financial-report-sheet">
            <!-- KOP SURAT RESMI (Tampil di Print & Preview Laporan) -->
            <div class="tvk-report-letterhead">
                <div class="tvk-report-lh-left">
                    <div class="tvk-brand" style="margin-bottom: 4px;">
                        <span class="tvk-brand-wordmark" style="color: #0194F3; font-size: 28px;"><?= $brand_word ?></span>
                        <svg class="tvk-brand-bird" viewBox="0 0 28 24" width="24" height="20" fill="none" aria-hidden="true" style="color: #0194F3;">
                            <path d="M26.5 3.5C21.5 4.2 17.2 7.4 14.5 11.2C11.8 8.2 7.2 6.5 2 7.5C6.2 10.2 9.4 13.8 11.2 18.5C13.8 15.8 17.5 14.5 22.5 15C19.2 12.2 19.5 8.5 26.5 3.5Z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--text-primary);">
                        PT <?= strtoupper(htmlspecialchars($settings['nama_perusahaan'] ?? 'RIMBA RENT')) ?> INDONESIA
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        <?= htmlspecialchars($settings['alamat_perusahaan'] ?? 'Jl. Adventure No. 123, Bandung, Jawa Barat') ?>
                    </div>
                </div>

                <div class="tvk-report-lh-right">
                    <h2 style="font-size: 18px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.03em;">
                        LAPORAN KEUANGAN TRANSAKSI SEWA
                    </h2>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">
                        No. Dokumen: <strong>LAP-KEU/RR/<?= date('Y/m/d') ?></strong><br>
                        Tanggal Cetak: <strong><?= tanggal_indo(date('Y-m-d')) ?>, <?= date('H:i') ?> WIB</strong><br>
                        Kategori Filter: <strong><?= $filter_status === 'all' ? 'Seluruh Transaksi' : htmlspecialchars($filter_status) ?></strong>
                    </div>
                </div>
            </div>

            <!-- Filter Bar di Layar (Tidak ikut tercetak) -->
            <div class="tvk-section-head no-print" style="margin-bottom: 16px;">
                <span style="font-size: 13px; font-weight: 700; color: var(--text-secondary);">Filter Status Transaksi:</span>
                <div class="tvk-chip-group">
                    <?php
                    $st_tabs = ['all' => 'Semua', 'Lunas' => 'Lunas', 'Menunggu Verifikasi' => 'Menunggu Verifikasi', 'Belum Bayar' => 'Belum Bayar', 'Dibatalkan' => 'Dibatalkan'];
                    foreach ($st_tabs as $k => $v):
                    ?>
                        <a href="laporan.php?status=<?= urlencode($k) ?>" class="tvk-chip <?= $filter_status === $k ? 'active' : '' ?>">
                            <?= htmlspecialchars($v) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (count($laporan) > 0): ?>
                <div class="tvk-report-table-wrap">
                    <table class="tvk-report-table">
                        <thead>
                            <tr>
                                <th style="width: 42px; text-align: center;">No</th>
                                <th>Kode Booking</th>
                                <th>Tanggal Order</th>
                                <th>Nama Penyewa</th>
                                <th>Paket Sewa</th>
                                <th>Periode Sewa</th>
                                <th>Status</th>
                                <th style="text-align: right;">Nominal (IDR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($laporan as $idx => $item): 
                                $st = $item['status_pembayaran'];
                                $dur = hitung_hari($item['tanggal_naik'], $item['tanggal_turun']);
                            ?>
                            <tr>
                                <td style="text-align: center;"><?= $idx + 1 ?></td>
                                <td style="font-family: monospace; font-weight: 700;"><?= htmlspecialchars($item['kode_booking']) ?></td>
                                <td><?= date('d/m/Y', strtotime($item['created_at'])) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($item['nama_lengkap']) ?></strong><br>
                                    <small style="color: var(--text-secondary);"><?= htmlspecialchars($item['email']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($item['nama_paket']) ?></td>
                                <td>
                                    <?= date('d/m/Y', strtotime($item['tanggal_naik'])) ?> – <?= date('d/m/Y', strtotime($item['tanggal_turun'])) ?>
                                    <small style="color: var(--text-secondary);"> (<?= $dur ?> hr)</small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($st) ?></strong>
                                </td>
                                <td style="text-align: right; font-weight: 700;">
                                    <?= rupiah($item['total_harga']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7" style="text-align: right; font-weight: 700;">TOTAL PENDAPATAN SAH (STATUS LUNAS):</td>
                                <td style="text-align: right; font-weight: 800; color: var(--status-green); font-size: 15px;">
                                    <?= rupiah($subtotal_lunas_ditampilkan) ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="7" style="text-align: right; font-weight: 700;">TOTAL NILAI SELURUH TRANSAKSI TERCATAT:</td>
                                <td style="text-align: right; font-weight: 800; color: var(--text-primary); font-size: 15px;">
                                    <?= rupiah($subtotal_ditampilkan) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Kolom Pengesahan / Tanda Tangan Standar Laporan Keuangan -->
                <div class="tvk-report-signature-grid">
                    <div>
                        <p style="font-size: 12px; color: var(--text-secondary);">
                            <strong>Catatan Audit:</strong><br>
                            1. Pendapatan bersih yang diakui dalam kas perusahaan hanya berasal dari transaksi berstatus <strong>Lunas</strong>.<br>
                            2. Dokumen ini dihasilkan secara otomatis oleh Sistem Informasi Manajemen <?= htmlspecialchars($settings['nama_perusahaan']) ?>.
                        </p>
                    </div>
                    <div class="tvk-report-sign-box">
                        <div>Bandung, <?= tanggal_indo(date('Y-m-d')) ?></div>
                        <div style="font-weight: 700; margin-top: 2px;">Mengetahui & Mengesahkan,</div>
                        <div style="height: 64px;"></div>
                        <div style="font-weight: 800; text-decoration: underline;">
                            <?= htmlspecialchars($admin_data['nama_lengkap'] ?? 'Administrator Keuangan') ?>
                        </div>
                        <div style="font-size: 12px; color: var(--text-secondary);">Divisi Keuangan & Operasional</div>
                    </div>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 48px; color: var(--text-secondary);">Tidak ada data transaksi pada filter ini.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="../assets/js/script.js?v=6.0"></script>
</body>
</html>

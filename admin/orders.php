<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Update status pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = escape($_POST['status']);

    if (query("UPDATE orders SET status_pembayaran = '$status' WHERE id = $order_id")) {
        set_flash('success', 'Status pembayaran pesanan berhasil diperbarui menjadi "' . $status . '"!');
    } else {
        set_flash('error', 'Gagal memperbarui status pembayaran.');
    }
    redirect('orders.php');
}

// Hapus order
if (isset($_GET['hapus'])) {
    $del_id = intval($_GET['hapus']);
    if (query("DELETE FROM orders WHERE id = $del_id")) {
        set_flash('success', 'Data pesanan berhasil dihapus.');
    } else {
        set_flash('error', 'Gagal menghapus data pesanan.');
    }
    redirect('orders.php');
}

$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : 'all';
$where = "1=1";
if (in_array($status_filter, ['Belum Bayar', 'Menunggu Verifikasi', 'Lunas', 'Dibatalkan'])) {
    $where .= " AND o.status_pembayaran = '" . escape($status_filter) . "'";
}

$orders = fetch_all("SELECT o.*, u.nama_lengkap, u.email, u.no_hp, p.nama_paket 
                     FROM orders o 
                     JOIN users u ON o.user_id = u.id 
                     JOIN paket p ON o.paket_id = p.id 
                     WHERE $where
                     ORDER BY o.created_at DESC");

$admin_page = 'orders';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan — Admin Rimba Rent</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>
<div class="admin-container">
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <span class="tvk-badge-blue">Manajemen Transaksi</span>
                <h1>Kelola Pesanan & Verifikasi Pembayaran</h1>
            </div>
        </div>

        <?php display_flash(); ?>

        <!-- Filter Chips -->
        <div class="tvk-filter-bar" style="margin-bottom: 20px;">
            <div class="tvk-chip-group">
                <?php
                $tabs = [
                    'all' => 'Semua Order',
                    'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                    'Belum Bayar' => 'Belum Bayar',
                    'Lunas' => 'Lunas',
                    'Dibatalkan' => 'Dibatalkan'
                ];
                foreach ($tabs as $k => $lbl):
                ?>
                    <a href="orders.php?status=<?= urlencode($k) ?>" class="tvk-chip <?= $status_filter === $k ? 'active' : '' ?>">
                        <?= htmlspecialchars($lbl) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="tvk-surface-box">
            <?php if (count($orders) > 0): ?>
                <div tabindex="0" role="region" aria-labelledby="admin-orders-caption" class="table-wrapper">
                    <table class="tvk-table">
                        <caption id="admin-orders-caption">Daftar Pesanan Masuk (<?= count($orders) ?> data)</caption>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Penyewa & Kontak</th>
                                <th>Paket & Jadwal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Bukti Transfer</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): 
                                $st = $order['status_pembayaran'];
                                $st_class = $st === 'Lunas' ? 'tvk-status-success' : ($st === 'Menunggu Verifikasi' ? 'tvk-status-warning' : 'tvk-status-danger');
                            ?>
                            <tr>
                                <th style="font-family: monospace; color: var(--primary-blue);">
                                    <?= htmlspecialchars($order['kode_booking']) ?>
                                </th>
                                <td>
                                    <strong><?= htmlspecialchars($order['nama_lengkap']) ?></strong><br>
                                    <small style="color: var(--text-secondary);"><?= htmlspecialchars($order['email']) ?> • <?= htmlspecialchars($order['no_hp']) ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($order['nama_paket']) ?></strong><br>
                                    <small style="color: var(--text-secondary);">
                                        <?= date('d/m/Y', strtotime($order['tanggal_naik'])) ?> – <?= date('d/m/Y', strtotime($order['tanggal_turun'])) ?>
                                    </small>
                                </td>
                                <td style="font-weight: 800; color: var(--primary-orange);">
                                    <?= rupiah($order['total_harga']) ?>
                                </td>
                                <td>
                                    <span class="tvk-badge-status <?= $st_class ?>"><?= htmlspecialchars($st) ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($order['bukti_pembayaran'])): ?>
                                        <button type="button" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm"
                                                onclick="openBuktiModal('../assets/images/bukti/<?= htmlspecialchars($order['bukti_pembayaran']) ?>', '<?= htmlspecialchars($order['kode_booking']) ?>')">
                                            Lihat Bukti
                                        </button>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 12px;">Belum upload</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        <button type="button" class="tvk-btn tvk-btn-primary tvk-btn-sm"
                                                onclick="openUpdateStatusModal(<?= (int)$order['id'] ?>, '<?= htmlspecialchars($order['kode_booking']) ?>', '<?= htmlspecialchars($st) ?>')">
                                            Ubah Status
                                        </button>
                                        <a href="orders.php?hapus=<?= (int)$order['id'] ?>"
                                           onclick="return confirm('Hapus data pesanan <?= htmlspecialchars($order['kode_booking']) ?>?')"
                                           class="tvk-btn tvk-btn-danger tvk-btn-sm">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 48px; color: var(--text-secondary);">Tidak ada data pesanan untuk filter ini.</p>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- NATIVE MODAL: UPDATE STATUS PEMBAYARAN -->
<dialog id="update-status-dialog" class="tvk-dialog" closedby="any" aria-labelledby="upd-status-title">
    <div class="tvk-dialog-header">
        <div>
            <span class="tvk-badge-blue" id="modal_kode_label">Kode Booking</span>
            <h2 id="upd-status-title">Perbarui Status Pembayaran</h2>
        </div>
        <button type="button" class="tvk-dialog-close" onclick="closeModalById('update-status-dialog')" aria-label="Tutup">✕</button>
    </div>
    <div class="tvk-dialog-body">
        <form method="POST">
            <input type="hidden" name="order_id" id="modal_order_id">
            <div class="tvk-form-group">
                <label for="modal_status">Pilih Status Pembayaran Baru</label>
                <select name="status" id="modal_status" required autofocus>
                    <option value="Belum Bayar">Belum Bayar</option>
                    <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                    <option value="Lunas">Lunas (Terverifikasi)</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <div class="tvk-dialog-actions">
                <button type="button" class="tvk-btn tvk-btn-ghost" onclick="closeModalById('update-status-dialog')">Batal</button>
                <button type="submit" name="update_status" class="tvk-btn tvk-btn-orange">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</dialog>

<!-- NATIVE MODAL: PREVIEW BUKTI PEMBAYARAN -->
<dialog id="bukti-preview-dialog" class="tvk-dialog" closedby="any" aria-labelledby="bukti-dialog-title">
    <div class="tvk-dialog-header">
        <div>
            <span class="tvk-badge-blue">Lampiran Pembayaran</span>
            <h2 id="bukti-dialog-title">Bukti Transfer</h2>
        </div>
        <button type="button" class="tvk-dialog-close" onclick="closeModalById('bukti-preview-dialog')" aria-label="Tutup">✕</button>
    </div>
    <div class="tvk-dialog-body" style="text-align: center;">
        <img id="bukti-dialog-img" src="" alt="Bukti Pembayaran" style="max-height: 60vh; margin-inline: auto; border-radius: 8px; border: 1px solid var(--border-color);">
        <div class="tvk-dialog-actions">
            <a id="bukti-open-newtab" href="#" target="_blank" class="tvk-btn tvk-btn-outline-blue">Buka Ukuran Penuh ↗</a>
            <button type="button" class="tvk-btn tvk-btn-primary" onclick="closeModalById('bukti-preview-dialog')">Tutup</button>
        </div>
    </div>
</dialog>

<script src="../assets/js/script.js?v=6.0"></script>
<script>
function openUpdateStatusModal(orderId, kode, currentStatus) {
    document.getElementById('modal_order_id').value = orderId;
    document.getElementById('modal_kode_label').textContent = kode;
    document.getElementById('modal_status').value = currentStatus;
    openModalById('update-status-dialog');
}

function openBuktiModal(imgSrc, kode) {
    document.getElementById('bukti-dialog-title').textContent = 'Bukti Transfer — ' + kode;
    document.getElementById('bukti-dialog-img').src = imgSrc;
    document.getElementById('bukti-open-newtab').href = imgSrc;
    openModalById('bukti-preview-dialog');
}
</script>
</body>
</html>

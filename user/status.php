<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'status.php';
    redirect('login.php');
}

$settings = get_interface_settings();
$user = get_user_data($_SESSION['user_id']);
$uid = intval($_SESSION['user_id']);

// Proses batalkan pesanan oleh user (hanya jika masih Belum Bayar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batalkan_pesanan'])) {
    $kode_batal = escape($_POST['kode_booking'] ?? '');
    $cek_order = fetch_single("SELECT * FROM orders WHERE kode_booking = '$kode_batal' AND user_id = $uid");
    if ($cek_order && $cek_order['status_pembayaran'] === 'Belum Bayar') {
        query("UPDATE orders SET status_pembayaran = 'Dibatalkan' WHERE id = " . intval($cek_order['id']));
        set_flash('warning', 'Pesanan ' . $kode_batal . ' telah dibatalkan.');
    }
    redirect('status.php?kode=' . urlencode($kode_batal));
}

// Proses upload bukti pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_bukti'])) {
    $kode_booking = escape($_POST['kode_booking'] ?? '');

    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === 0) {
        $filename = upload_file($_FILES['bukti_pembayaran'], 'bukti');

        if ($filename) {
            $query = "UPDATE orders SET bukti_pembayaran = '$filename', status_pembayaran = 'Menunggu Verifikasi' 
                      WHERE kode_booking = '$kode_booking' AND user_id = $uid";

            if (query($query)) {
                set_flash('success', 'Bukti pembayaran berhasil diunggah! Admin kami akan segera memverifikasi pesanan Anda.');
                redirect('status.php?kode=' . urlencode($kode_booking));
            } else {
                set_flash('error', 'Gagal memperbarui data bukti pembayaran.');
            }
        } else {
            set_flash('error', 'Format file tidak didukung atau ukuran melebihi 5MB (Gunakan JPG, PNG, atau WEBP).');
        }
    } else {
        set_flash('warning', 'Silakan pilih file foto bukti transfer terlebih dahulu.');
    }
}

// Cek apakah sedang membuka detail satu kode booking
$show_detail = false;
$order_detail = null;
if (isset($_GET['kode']) && trim($_GET['kode']) !== '') {
    $kode = escape(clean_input($_GET['kode']));
    $query = "SELECT o.*, p.nama_paket, p.harga, p.foto_paket, p.deskripsi 
              FROM orders o 
              JOIN paket p ON o.paket_id = p.id 
              WHERE o.kode_booking = '$kode' AND o.user_id = $uid";
    $order_detail = fetch_single($query);
    $show_detail = ($order_detail !== null);
}

// Filter daftar semua pesanan user
$status_filter = isset($_GET['filter']) ? clean_input($_GET['filter']) : 'all';
$where_filter = "o.user_id = $uid";
if (in_array($status_filter, ['Belum Bayar', 'Menunggu Verifikasi', 'Lunas', 'Dibatalkan'])) {
    $where_filter .= " AND o.status_pembayaran = '" . escape($status_filter) . "'";
}

$orders = fetch_all("SELECT o.*, p.nama_paket, p.foto_paket 
                     FROM orders o 
                     JOIN paket p ON o.paket_id = p.id 
                     WHERE $where_filter 
                     ORDER BY o.created_at DESC");

$brand_word = strtolower(str_replace(' ', '', htmlspecialchars($settings['nama_perusahaan'] ?? 'rimbarent')));
$base_path = '../';
$active_page = 'status';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan & E-Voucher — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="tvk-container tvk-section">

<?php if ($show_detail): 
    $st = $order_detail['status_pembayaran'];
    $st_class = $st === 'Lunas' ? 'tvk-status-success' : ($st === 'Menunggu Verifikasi' ? 'tvk-status-warning' : 'tvk-status-danger');
    $durasi = hitung_hari($order_detail['tanggal_naik'], $order_detail['tanggal_turun']);
    $paket_meta = get_paket_metadata([
        'id' => $order_detail['paket_id'],
        'nama_paket' => $order_detail['nama_paket'],
        'harga' => $order_detail['harga'],
        'deskripsi' => $order_detail['deskripsi']
    ]);
?>
    <!-- Navigasi Kembali & Cetak -->
    <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <a href="status.php" class="tvk-btn tvk-btn-ghost tvk-btn-sm">← Kembali ke Daftar Pesanan</a>
        <div style="display: flex; gap: 10px;">
            <button type="button" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm" onclick="window.print()">
                <?= tvk_icon('printer', 15) ?>
                <span>Cetak E-Voucher Resmi</span>
            </button>
            <a href="booking.php" class="tvk-btn tvk-btn-primary tvk-btn-sm">Booking Paket Baru</a>
        </div>
    </div>

    <div class="tvk-checkout-layout tvk-voucher-layout">
        <!-- Kolom Kiri: E-VOUCHER RESMI STANDAR OTA + FORM UPLOAD BUKTI -->
        <div style="display: grid; gap: 22px;">
            <!-- DOKUMEN E-VOUCHER STANDAR -->
            <div class="tvk-evoucher-doc">
                <!-- Header E-Voucher -->
                <div class="tvk-evoucher-header">
                    <div>
                        <div class="tvk-brand" style="margin-bottom: 4px;">
                            <span class="tvk-brand-wordmark" style="color: #0194F3; font-size: 26px;"><?= $brand_word ?></span>
                            <svg class="tvk-brand-bird" viewBox="0 0 28 24" width="24" height="20" fill="none" aria-hidden="true" style="color: #0194F3;">
                                <path d="M26.5 3.5C21.5 4.2 17.2 7.4 14.5 11.2C11.8 8.2 7.2 6.5 2 7.5C6.2 10.2 9.4 13.8 11.2 18.5C13.8 15.8 17.5 14.5 22.5 15C19.2 12.2 19.5 8.5 26.5 3.5Z" fill="currentColor"/>
                            </svg>
                        </div>
                        <span style="font-size: 11px; color: var(--text-secondary); font-weight: 600;">
                            <?= htmlspecialchars($settings['alamat_perusahaan'] ?? 'Jl. Adventure No. 123, Bandung') ?>
                        </span>
                    </div>

                    <div style="text-align: right;">
                        <span class="tvk-evoucher-label">E-VOUCHER / BUKTI BOOKING</span>
                        <div class="tvk-evoucher-code">
                            <span><?= htmlspecialchars($order_detail['kode_booking']) ?></span>
                            <button type="button" class="tvk-btn-copy no-print" onclick="copyToClipboard('<?= htmlspecialchars($order_detail['kode_booking']) ?>', 'Kode Booking')">
                                Salin
                            </button>
                        </div>
                        <span class="tvk-badge-status <?= $st_class ?>" style="margin-top: 6px;">
                            STATUS: <?= strtoupper(htmlspecialchars($st)) ?>
                        </span>
                    </div>
                </div>

                <!-- Ringkasan Utama Paket & Barcode E-Voucher -->
                <div class="tvk-evoucher-main-grid">
                    <div>
                        <span class="tvk-evoucher-sub">PAKET PERLENGKAPAN DIPESAN</span>
                        <h2 style="font-size: 20px; font-weight: 800; color: var(--text-primary); margin-top: 2px;">
                            <?= htmlspecialchars($order_detail['nama_paket']) ?> (Kapasitas <?= htmlspecialchars($paket_meta['kapasitas_label']) ?>)
                        </h2>
                        <p style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;">
                            Tanggal Pemesanan: <?= date('d F Y, H:i', strtotime($order_detail['created_at'])) ?> WIB
                        </p>

                        <div style="margin-top: 12px;">
                            <span class="tvk-evoucher-sub">DAFTAR PERLENGKAPAN TERMASUK:</span>
                            <div class="tvk-gear-tags" style="margin-top: 6px; margin-bottom: 0;">
                                <?php foreach ($paket_meta['fasilitas'] as $item_fas): ?>
                                    <span class="tvk-gear-tag">✓ <?= htmlspecialchars($item_fas) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Barcode / QR E-Tiket -->
                    <div class="tvk-evoucher-qr-box">
                        <svg viewBox="0 0 120 120" width="88" height="88" aria-label="QR Code E-Voucher" style="border: 1px solid var(--border-subtle); padding: 6px; border-radius: 8px; background: #fff;">
                            <rect x="8" y="8" width="30" height="30" fill="none" stroke="#03121A" stroke-width="6"/>
                            <rect x="17" y="17" width="12" height="12" fill="#03121A"/>
                            <rect x="82" y="8" width="30" height="30" fill="none" stroke="#03121A" stroke-width="6"/>
                            <rect x="91" y="17" width="12" height="12" fill="#03121A"/>
                            <rect x="8" y="82" width="30" height="30" fill="none" stroke="#03121A" stroke-width="6"/>
                            <rect x="17" y="91" width="12" height="12" fill="#03121A"/>
                            <rect x="48" y="12" width="8" height="8" fill="#03121A"/>
                            <rect x="62" y="12" width="8" height="16" fill="#03121A"/>
                            <rect x="48" y="28" width="10" height="10" fill="#03121A"/>
                            <rect x="12" y="48" width="16" height="8" fill="#03121A"/>
                            <rect x="36" y="48" width="12" height="12" fill="#0194F3"/>
                            <rect x="54" y="46" width="16" height="16" fill="#03121A"/>
                            <rect x="78" y="48" width="10" height="14" fill="#03121A"/>
                            <rect x="96" y="48" width="14" height="8" fill="#03121A"/>
                            <rect x="46" y="68" width="12" height="10" fill="#03121A"/>
                            <rect x="64" y="70" width="10" height="18" fill="#03121A"/>
                            <rect x="82" y="72" width="28" height="8" fill="#03121A"/>
                            <rect x="48" y="88" width="12" height="22" fill="#03121A"/>
                            <rect x="68" y="94" width="16" height="16" fill="#03121A"/>
                            <rect x="90" y="88" width="20" height="22" fill="#03121A"/>
                        </svg>
                        <small style="font-family: monospace; font-size: 10px; color: var(--text-secondary); margin-top: 4px;">
                            <?= htmlspecialchars($order_detail['kode_booking']) ?>
                        </small>
                    </div>
                </div>

                <!-- Kotak Jadwal Check-in / Ambil & Check-out / Kembali -->
                <div class="tvk-evoucher-schedule-bar">
                    <div class="tvk-evoucher-sched-col">
                        <span class="tvk-evoucher-sub">TANGGAL AMBIL ALAT (CHECK-IN)</span>
                        <strong><?= tanggal_indo($order_detail['tanggal_naik']) ?></strong>
                        <small>Jam Operasional: 08.00 – 20.00 WIB</small>
                    </div>
                    <div class="tvk-evoucher-sched-duration">
                        <span><?= $durasi ?> Hari</span>
                    </div>
                    <div class="tvk-evoucher-sched-col">
                        <span class="tvk-evoucher-sub">TANGGAL PENGEMBALIAN (CHECK-OUT)</span>
                        <strong><?= tanggal_indo($order_detail['tanggal_turun']) ?></strong>
                        <small>Batas Pengembalian: Maks. 21.00 WIB</small>
                    </div>
                </div>

                <!-- Data Penyewa & Rincian Biaya -->
                <div class="tvk-evoucher-details-split">
                    <div>
                        <span class="tvk-evoucher-sub">DATA PENYEWA UTAMA</span>
                        <table class="tvk-evoucher-meta-table">
                            <tr>
                                <td>Nama Penyewa</td>
                                <td><strong><?= htmlspecialchars($user['nama_lengkap']) ?></strong></td>
                            </tr>
                            <tr>
                                <td>Identitas Jaminan</td>
                                <td><strong><?= htmlspecialchars($user['jenis_identitas'] . ' - ' . $user['no_identitas']) ?></strong></td>
                            </tr>
                            <tr>
                                <td>No. Telepon / WA</td>
                                <td><?= htmlspecialchars($user['no_hp']) ?></td>
                            </tr>
                            <tr>
                                <td>E-mail</td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                            </tr>
                        </table>
                    </div>

                    <div>
                        <span class="tvk-evoucher-sub">RINCIAN PEMBAYARAN</span>
                        <table class="tvk-evoucher-meta-table">
                            <tr>
                                <td>Harga Paket / Hari</td>
                                <td style="text-align: right;"><?= rupiah($order_detail['harga']) ?></td>
                            </tr>
                            <tr>
                                <td>Durasi Sewa</td>
                                <td style="text-align: right;"><?= $durasi ?> Hari</td>
                            </tr>
                            <tr class="tvk-evoucher-total-row">
                                <td><strong>Total Pembayaran</strong></td>
                                <td style="text-align: right;"><strong style="color: var(--primary-orange); font-size: 17px;"><?= rupiah($order_detail['total_harga']) ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Catatan Kaki E-Voucher -->
                <div class="tvk-evoucher-footer-notes">
                    <strong>Informasi Penting Saat Pengambilan Alat di Basecamp:</strong>
                    <ol>
                        <li>Tunjukkan <strong>E-Voucher</strong> ini (cetak atau melalui layar smartphone) beserta <strong><?= htmlspecialchars($user['jenis_identitas']) ?> asli</strong> atas nama <strong><?= htmlspecialchars($user['nama_lengkap']) ?></strong> sebagai jaminan sewa.</li>
                        <li>Penyewa wajib memeriksa kelengkapan dan kondisi fisik tenda serta peralatan bersama petugas sebelum meninggalkan basecamp.</li>
                    </ol>
                </div>
            </div>

            <!-- FORM UPLOAD BUKTI PEMBAYARAN (Hanya muncul di layar, tidak ikut tercetak) -->
            <?php if ($st === 'Belum Bayar' || $st === 'Menunggu Verifikasi'): ?>
            <div class="tvk-surface-box no-print">
                <h3 style="font-size: 17px; font-weight: 800; margin-bottom: 6px;">
                    <?= $order_detail['bukti_pembayaran'] ? 'Perbarui Bukti Pembayaran' : 'Unggah Bukti Pembayaran' ?>
                </h3>
                <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 14px;">
                    Sudah melakukan pembayaran via Transfer Bank, E-Wallet, atau Scan QRIS? Unggah tangkapan layar/foto struk pembayaran Anda di bawah ini.
                </p>

                <?php if (!empty($order_detail['bukti_pembayaran'])): ?>
                    <div style="margin-bottom: 14px; padding: 12px; background: var(--status-green-bg); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                        <span style="font-size: 13px; font-weight: 700; color: var(--status-green);">
                            ✓ Bukti pembayaran sudah terunggah (<?= htmlspecialchars($order_detail['bukti_pembayaran']) ?>)
                        </span>
                        <a href="../assets/images/bukti/<?= htmlspecialchars($order_detail['bukti_pembayaran']) ?>" target="_blank" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm">
                            Lihat Bukti Saat Ini
                        </a>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="kode_booking" value="<?= htmlspecialchars($order_detail['kode_booking']) ?>">
                    <div class="tvk-form-group">
                        <input type="file" name="bukti_pembayaran" accept="image/*" required onchange="previewImage(this, 'bukti-preview')">
                    </div>
                    <img id="bukti-preview" src="" alt="Preview Bukti" style="display: none; max-width: 240px; border-radius: 8px; margin-bottom: 14px; border: 1px solid var(--border-color);">

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="submit" name="upload_bukti" class="tvk-btn tvk-btn-orange">
                            Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>

                <?php if ($st === 'Belum Bayar'): ?>
                    <form method="POST" style="margin-top: 12px;" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                        <input type="hidden" name="kode_booking" value="<?= htmlspecialchars($order_detail['kode_booking']) ?>">
                        <button type="submit" name="batalkan_pesanan" class="tvk-btn tvk-btn-danger tvk-btn-sm">
                            Batalkan Pesanan Ini
                        </button>
                    </form>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Kolom Kanan: INSTRUKSI PEMBAYARAN RESMI + CONTOH PEMBAYARAN VIA QRIS (Hanya di layar) -->
        <aside class="tvk-surface-box no-print">
            <h2 style="font-size: 18px; font-weight: 800; padding-bottom: 12px; border-bottom: 1px solid var(--border-subtle); margin-bottom: 14px;">
                Metode & Instruksi Pembayaran
            </h2>

            <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 14px;">
                Selesaikan pembayaran sebesar <strong style="color: var(--primary-orange);"><?= rupiah($order_detail['total_harga']) ?></strong> melalui QRIS atau transfer rekening resmi berikut:
            </p>

            <!-- KARTU PEMBAYARAN INSTAN VIA QRIS -->
            <div class="tvk-qris-box">
                <div class="tvk-qris-header">
                    <div>
                        <span class="tvk-pay-badge" style="background: #00875A;">QRIS</span>
                        <strong style="font-size: 14px; margin-left: 6px;">Scan Semua E-Wallet & M-Banking</strong>
                    </div>
                    <span style="font-size: 11px; font-weight: 700; color: var(--status-green);">Instan</span>
                </div>

                <div class="tvk-qris-card-visual">
                    <div class="tvk-qris-merchant-title">PT RIMBA RENT INDONESIA</div>
                    <div class="tvk-qris-nmid">NMID: ID1026098199133A01</div>

                    <!-- Kode QRIS Standar Visual -->
                    <div class="tvk-qris-svg-frame" onclick="openModalById('qris-zoom-dialog')" title="Klik untuk memperbesar QRIS">
                        <svg viewBox="0 0 160 160" width="145" height="145" aria-label="Kode QRIS PT Rimba Rent Indonesia">
                            <rect width="160" height="160" fill="#FFFFFF"/>
                            <rect x="10" y="10" width="38" height="38" fill="none" stroke="#03121A" stroke-width="7"/>
                            <rect x="21" y="21" width="16" height="16" fill="#03121A"/>
                            <rect x="112" y="10" width="38" height="38" fill="none" stroke="#03121A" stroke-width="7"/>
                            <rect x="123" y="21" width="16" height="16" fill="#03121A"/>
                            <rect x="10" y="112" width="38" height="38" fill="none" stroke="#03121A" stroke-width="7"/>
                            <rect x="21" y="123" width="16" height="16" fill="#03121A"/>
                            <!-- Pattern Matrix -->
                            <rect x="58" y="12" width="10" height="10" fill="#03121A"/>
                            <rect x="76" y="12" width="18" height="10" fill="#03121A"/>
                            <rect x="64" y="28" width="12" height="18" fill="#03121A"/>
                            <rect x="84" y="30" width="16" height="10" fill="#03121A"/>
                            <rect x="12" y="58" width="20" height="10" fill="#03121A"/>
                            <rect x="40" y="56" width="14" height="14" fill="#03121A"/>
                            <rect x="64" y="64" width="32" height="32" rx="6" fill="#0194F3"/>
                            <text x="80" y="84" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="800" font-family="sans-serif">QRIS</text>
                            <rect x="104" y="58" width="14" height="22" fill="#03121A"/>
                            <rect x="126" y="60" width="22" height="10" fill="#03121A"/>
                            <rect x="14" y="78" width="12" height="22" fill="#03121A"/>
                            <rect x="36" y="82" width="18" height="12" fill="#03121A"/>
                            <rect x="106" y="88" width="18" height="14" fill="#03121A"/>
                            <rect x="132" y="80" width="16" height="24" fill="#03121A"/>
                            <rect x="58" y="106" width="16" height="12" fill="#03121A"/>
                            <rect x="82" y="104" width="12" height="22" fill="#03121A"/>
                            <rect x="60" y="126" width="20" height="22" fill="#03121A"/>
                            <rect x="90" y="132" width="24" height="16" fill="#03121A"/>
                            <rect x="122" y="114" width="26" height="34" fill="#03121A"/>
                            <rect x="129" y="121" width="12" height="20" fill="#FFFFFF"/>
                        </svg>
                    </div>

                    <div style="font-size: 12px; color: var(--text-secondary); margin-top: 8px;">
                        Nominal: <strong style="color: var(--primary-orange);"><?= rupiah($order_detail['total_harga']) ?></strong>
                    </div>
                    <button type="button" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm" style="margin-top: 8px; width: 100%;" onclick="openModalById('qris-zoom-dialog')">
                        Lihat Cara Bayar & Perbesar QRIS
                    </button>
                </div>
            </div>

            <!-- TRANSFER BANK & E-WALLET -->
            <div style="font-size: 12px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; margin: 16px 0 8px;">
                Atau Transfer Manual ke Rekening Resmi:
            </div>

            <div style="display: grid; gap: 8px; margin-bottom: 18px;">
                <?php
                $rekening_list = [
                    ['bank' => 'Bank BCA', 'warna' => '#005baa', 'norek' => '98199133881', 'atas_nama' => 'PT Rimba Rent Indonesia'],
                    ['bank' => 'Bank BRI', 'warna' => '#00529C', 'norek' => '034101000743301', 'atas_nama' => 'PT Rimba Rent Indonesia'],
                    ['bank' => 'Bank Mandiri', 'warna' => '#FFB700', 'norek' => '1310098199133', 'atas_nama' => 'PT Rimba Rent Indonesia'],
                    ['bank' => 'DANA / OVO', 'warna' => '#118EEA', 'norek' => '081298199133', 'atas_nama' => 'Rimba Rent Official']
                ];
                foreach ($rekening_list as $rek):
                ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 12px; background: var(--bg-light); border-radius: var(--radius-sm); border: 1px solid var(--border-subtle);">
                    <div>
                        <span class="tvk-pay-badge" style="background: <?= $rek['warna'] ?>; <?= $rek['bank'] === 'Bank Mandiri' ? 'color:#03121A;' : '' ?> display: inline-block; margin-bottom: 3px;">
                            <?= $rek['bank'] ?>
                        </span>
                        <div style="font-family: monospace; font-weight: 800; font-size: 14px;"><?= $rek['norek'] ?></div>
                        <small style="font-size: 11px; color: var(--text-secondary);">a.n. <?= $rek['atas_nama'] ?></small>
                    </div>
                    <button type="button" class="tvk-btn-copy" onclick="copyToClipboard('<?= $rek['norek'] ?>', 'No. Rekening <?= $rek['bank'] ?>')">
                        Salin
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>

    <!-- MODAL PANDUAN & PERBESAR QRIS -->
    <dialog id="qris-zoom-dialog" class="tvk-dialog no-print" closedby="any" aria-labelledby="qris-dialog-title">
        <div class="tvk-dialog-header">
            <div>
                <span class="tvk-badge-blue">Standar Pembayaran QR Nasional</span>
                <h2 id="qris-dialog-title">Pembayaran via QRIS Resmi</h2>
            </div>
            <button type="button" class="tvk-dialog-close" onclick="closeModalById('qris-zoom-dialog')" aria-label="Tutup">✕</button>
        </div>
        <div class="tvk-dialog-body" style="text-align: center;">
            <div class="tvk-qris-card-visual" style="max-width: 320px; margin-inline: auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span class="tvk-pay-badge" style="background: #00875A;">QRIS</span>
                    <span style="font-size: 11px; font-weight: 700; color: var(--text-secondary);">GPN • Terverifikasi</span>
                </div>
                <div class="tvk-qris-merchant-title" style="font-size: 16px;">PT RIMBA RENT INDONESIA</div>
                <div class="tvk-qris-nmid">NMID: ID1026098199133A01</div>

                <div style="margin: 12px auto; display: inline-block; padding: 10px; border: 2px solid var(--border-subtle); border-radius: 10px; background: #fff;">
                    <svg viewBox="0 0 160 160" width="210" height="210" aria-label="Kode QRIS Besar">
                        <rect width="160" height="160" fill="#FFFFFF"/>
                        <rect x="10" y="10" width="38" height="38" fill="none" stroke="#03121A" stroke-width="7"/>
                        <rect x="21" y="21" width="16" height="16" fill="#03121A"/>
                        <rect x="112" y="10" width="38" height="38" fill="none" stroke="#03121A" stroke-width="7"/>
                        <rect x="123" y="21" width="16" height="16" fill="#03121A"/>
                        <rect x="10" y="112" width="38" height="38" fill="none" stroke="#03121A" stroke-width="7"/>
                        <rect x="21" y="123" width="16" height="16" fill="#03121A"/>
                        <rect x="58" y="12" width="10" height="10" fill="#03121A"/>
                        <rect x="76" y="12" width="18" height="10" fill="#03121A"/>
                        <rect x="64" y="28" width="12" height="18" fill="#03121A"/>
                        <rect x="84" y="30" width="16" height="10" fill="#03121A"/>
                        <rect x="12" y="58" width="20" height="10" fill="#03121A"/>
                        <rect x="40" y="56" width="14" height="14" fill="#03121A"/>
                        <rect x="64" y="64" width="32" height="32" rx="6" fill="#0194F3"/>
                        <text x="80" y="84" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="800" font-family="sans-serif">QRIS</text>
                        <rect x="104" y="58" width="14" height="22" fill="#03121A"/>
                        <rect x="126" y="60" width="22" height="10" fill="#03121A"/>
                        <rect x="14" y="78" width="12" height="22" fill="#03121A"/>
                        <rect x="36" y="82" width="18" height="12" fill="#03121A"/>
                        <rect x="106" y="88" width="18" height="14" fill="#03121A"/>
                        <rect x="132" y="80" width="16" height="24" fill="#03121A"/>
                        <rect x="58" y="106" width="16" height="12" fill="#03121A"/>
                        <rect x="82" y="104" width="12" height="22" fill="#03121A"/>
                        <rect x="60" y="126" width="20" height="22" fill="#03121A"/>
                        <rect x="90" y="132" width="24" height="16" fill="#03121A"/>
                        <rect x="122" y="114" width="26" height="34" fill="#03121A"/>
                        <rect x="129" y="121" width="12" height="20" fill="#FFFFFF"/>
                    </svg>
                </div>

                <div style="background: var(--primary-orange-light); color: var(--primary-orange); padding: 8px 12px; border-radius: 6px; font-weight: 800; font-size: 15px;">
                    Total Bayar: <?= rupiah($order_detail['total_harga']) ?>
                </div>
            </div>

            <div style="text-align: left; margin-top: 18px; background: var(--bg-light); padding: 14px 16px; border-radius: 10px; font-size: 13px;">
                <strong>Langkah Pembayaran via QRIS:</strong>
                <ol style="margin: 8px 0 0 18px; display: grid; gap: 4px; color: var(--text-secondary);">
                    <li>Buka aplikasi <strong>BCA Mobile, Livin' by Mandiri, BRImo, GoPay, OVO, DANA, atau ShopeePay</strong>.</li>
                    <li>Pilih menu <strong>Bayar / Scan QRIS</strong> lalu arahkan kamera ke kode QR di atas.</li>
                    <li>Masukkan nominal tepat sebesar <strong><?= rupiah($order_detail['total_harga']) ?></strong> dan periksa nama penerima <strong>PT RIMBA RENT INDONESIA</strong>.</li>
                    <li>Simpan screenshot bukti transaksi berhasil, lalu unggah pada form <strong>Unggah Bukti Pembayaran</strong>.</li>
                </ol>
            </div>

            <div class="tvk-dialog-actions">
                <button type="button" class="tvk-btn tvk-btn-primary" onclick="closeModalById('qris-zoom-dialog')">Mengerti & Tutup</button>
            </div>
        </div>
    </dialog>

<?php else: ?>

    <!-- DAFTAR SEMUA PESANAN SAYA -->
    <div class="tvk-section-head">
        <div>
            <span class="tvk-badge-blue">Riwayat Transaksi</span>
            <h1 class="tvk-section-title" style="margin-top: 6px;">Daftar Pesanan Saya</h1>
            <p class="tvk-section-sub">Pantau status pembayaran dan buka E-Voucher penyewaan alat camping Anda.</p>
        </div>
        <a href="booking.php" class="tvk-btn tvk-btn-orange">+ Booking Paket Baru</a>
    </div>

    <!-- Filter Status Chips -->
    <div class="tvk-filter-bar" style="margin-bottom: 18px;">
        <div class="tvk-chip-group">
            <?php
            $filters = [
                'all' => 'Semua Pesanan',
                'Belum Bayar' => 'Belum Bayar',
                'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                'Lunas' => 'Lunas / Aktif',
                'Dibatalkan' => 'Dibatalkan'
            ];
            foreach ($filters as $key => $label):
            ?>
                <a href="status.php?filter=<?= urlencode($key) ?>"
                   class="tvk-chip <?= $status_filter === $key ? 'active' : '' ?>">
                    <?= htmlspecialchars($label) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (count($orders) > 0): ?>
        <div tabindex="0" role="region" aria-labelledby="orders-table-caption" class="table-wrapper">
            <table class="tvk-table">
                <caption id="orders-table-caption">Riwayat Pemesanan Paket Camping Anda</caption>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Paket Camping</th>
                        <th>Jadwal Sewa</th>
                        <th>Total Tagihan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): 
                        $st = $order['status_pembayaran'];
                        $st_class = $st === 'Lunas' ? 'tvk-status-success' : ($st === 'Menunggu Verifikasi' ? 'tvk-status-warning' : 'tvk-status-danger');
                    ?>
                    <tr>
                        <th style="font-family: monospace; color: var(--primary-blue); font-size: 14px;">
                            <?= htmlspecialchars($order['kode_booking']) ?>
                        </th>
                        <td>
                            <strong><?= htmlspecialchars($order['nama_paket']) ?></strong>
                        </td>
                        <td>
                            <?= tanggal_indo($order['tanggal_naik']) ?> – <?= tanggal_indo($order['tanggal_turun']) ?>
                        </td>
                        <td style="font-weight: 800; color: var(--primary-orange);">
                            <?= rupiah($order['total_harga']) ?>
                        </td>
                        <td>
                            <span class="tvk-badge-status <?= $st_class ?>">
                                <?= htmlspecialchars($st) ?>
                            </span>
                        </td>
                        <td>
                            <!-- Hanya tulisan Detail tanpa ikon sesuai permintaan -->
                            <a href="status.php?kode=<?= urlencode($order['kode_booking']) ?>" class="tvk-btn tvk-btn-primary tvk-btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="tvk-surface-box" style="text-align: center; padding: 56px 24px;">
            <h3 style="font-size: 20px; font-weight: 800; margin-bottom: 6px;">Belum Ada Pesanan pada Kategori Ini</h3>
            <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 20px;">
                Mulai petualangan Anda dengan memilih paket perlengkapan camping terbaik kami.
            </p>
            <a href="booking.php" class="tvk-btn tvk-btn-orange">Mulai Booking Paket Sekarang</a>
        </div>
    <?php endif; ?>

<?php endif; ?>

</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['paket_id'])) {
    $paket_id = intval($_POST['paket_id']);
    $tanggal_naik = escape($_POST['tanggal_naik']);
    $tanggal_turun = escape($_POST['tanggal_turun']);
    $kode_promo = strtoupper(trim(clean_input($_POST['kode_promo'] ?? '')));

    if (strtotime($tanggal_turun) < strtotime($tanggal_naik)) {
        $tanggal_turun = $tanggal_naik;
    }

    $_SESSION['booking_data'] = [
        'paket_id' => $paket_id,
        'tanggal_naik' => $tanggal_naik,
        'tanggal_turun' => $tanggal_turun,
        'kode_promo' => $kode_promo
    ];
} elseif (!isset($_SESSION['booking_data'])) {
    redirect('booking.php');
}

$booking = $_SESSION['booking_data'];
$user = get_user_data($_SESSION['user_id']);
$paket = fetch_single("SELECT * FROM paket WHERE id = " . intval($booking['paket_id']));
if (!$paket) {
    redirect('booking.php');
}
$meta = get_paket_metadata($paket);
$settings = get_interface_settings();

$jumlah_hari = hitung_hari($booking['tanggal_naik'], $booking['tanggal_turun']);
$subtotal = (float)$paket['harga'] * $jumlah_hari;
$promo_check = calculate_promo_discount($booking['kode_promo'] ?? '', $subtotal);
$diskon = $promo_check['valid'] ? (float)$promo_check['diskon'] : 0;
$total_harga = max(0, $subtotal - $diskon);

// Proses konfirmasi final & simpan ke tabel orders
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi_final'])) {
    $kode_booking = generate_kode_booking();
    $uid = intval($_SESSION['user_id']);
    $pid = intval($booking['paket_id']);
    $t_naik = escape($booking['tanggal_naik']);
    $t_turun = escape($booking['tanggal_turun']);

    $query = "INSERT INTO orders (kode_booking, user_id, paket_id, tanggal_naik, tanggal_turun, total_harga, status_pembayaran) 
              VALUES ('$kode_booking', $uid, $pid, '$t_naik', '$t_turun', $total_harga, 'Belum Bayar')";

    if (query($query)) {
        // Update kuota_terpakai jika ada jadwal di tabel kuota
        query("UPDATE kuota SET kuota_terpakai = kuota_terpakai + 1 
               WHERE paket_id = $pid AND tanggal_ambil = '$t_naik' AND kuota_terpakai < kuota_total");

        unset($_SESSION['booking_data']);
        set_flash('success', 'Pemesanan berhasil dibuat dengan kode ' . $kode_booking . '! Silakan selesaikan pembayaran.');
        redirect('status.php?kode=' . urlencode($kode_booking));
    } else {
        $error = 'Terjadi kesalahan saat menyimpan data pemesanan.';
    }
}

$base_path = '../';
$active_page = 'booking';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pemesanan — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="tvk-container">
    <!-- Stepper Alur Booking -->
    <div class="tvk-stepper" aria-label="Tahapan Pemesanan">
        <div class="tvk-step done">
            <span class="tvk-step-num">✓</span>
            <span>Pilih Paket & Jadwal</span>
        </div>
        <div class="tvk-step-line"></div>
        <div class="tvk-step active">
            <span class="tvk-step-num">2</span>
            <span>Konfirmasi Data Penyewa</span>
        </div>
        <div class="tvk-step-line"></div>
        <div class="tvk-step">
            <span class="tvk-step-num">3</span>
            <span>Pembayaran & E-Voucher</span>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="tvk-alert tvk-alert-error">
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="tvk-checkout-layout">
            <!-- Kiri: Detail Penyewa & Jadwal -->
            <div style="display: grid; gap: 20px;">
                <div class="tvk-surface-box">
                    <span class="tvk-badge-blue">Langkah 2 dari 3</span>
                    <h1 style="font-size: 22px; font-weight: 800; margin-top: 6px; margin-bottom: 6px;">
                        Periksa Kembali Data Penyewa
                    </h1>
                    <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 20px;">
                        Pastikan identitas di bawah ini sesuai dengan KTP/SIM asli yang akan ditunjukkan saat pengambilan alat di basecamp.
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 14px;">
                        <div class="tvk-form-group">
                            <label>Nama Lengkap Penyewa</label>
                            <input type="text" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" readonly>
                        </div>
                        <div class="tvk-form-group">
                            <label>E-mail Aktif</label>
                            <input type="text" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                        </div>
                        <div class="tvk-form-group">
                            <label>Nomor Handphone / WhatsApp</label>
                            <input type="text" value="<?= htmlspecialchars($user['no_hp']) ?>" readonly>
                        </div>
                        <div class="tvk-form-group">
                            <label>Jenis & Nomor Identitas</label>
                            <input type="text" value="<?= htmlspecialchars($user['jenis_identitas'] . ' - ' . $user['no_identitas']) ?>" readonly>
                        </div>
                        <div class="tvk-form-group">
                            <label>Tanggal Lahir</label>
                            <input type="text" value="<?= htmlspecialchars(tanggal_indo($user['tanggal_lahir'])) ?>" readonly>
                        </div>
                        <div class="tvk-form-group">
                            <label>Jenis Kelamin</label>
                            <input type="text" value="<?= htmlspecialchars($user['jenis_kelamin']) ?>" readonly>
                        </div>
                    </div>

                    <div class="tvk-form-group" style="margin-bottom: 0;">
                        <label>Alamat Domisili</label>
                        <textarea rows="2" readonly><?= htmlspecialchars($user['alamat']) ?></textarea>
                    </div>
                </div>

                <!-- Box Persetujuan -->
                <div class="tvk-surface-box" style="background: var(--primary-blue-light); border-color: rgba(1, 148, 243, 0.3);">
                    <label style="display: flex; align-items: flex-start; gap: 12px; cursor: pointer; font-size: 14px; font-weight: 600; color: var(--navy-blue);">
                        <input type="checkbox" required style="width: 20px; height: 20px; margin-top: 2px; accent-color: var(--primary-blue);">
                        <span>
                            Saya menyatakan bahwa data di atas benar dan menyetujui seluruh <strong>Peraturan & Ketentuan Sewa Alat</strong> di <?= htmlspecialchars($settings['nama_perusahaan']) ?>, serta bersedia melanjutkan ke tahap pembayaran.
                        </span>
                    </label>
                </div>
            </div>

            <!-- Kanan: Ringkasan Pesanan Final -->
            <aside class="tvk-surface-box tvk-sticky-summary">
                <h2 style="font-size: 18px; font-weight: 800; padding-bottom: 12px; border-bottom: 1px solid var(--border-subtle); margin-bottom: 14px;">
                    Rincian Pesanan Anda
                </h2>

                <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 16px; background: var(--bg-light); padding: 12px; border-radius: var(--radius-sm);">
                    <img src="<?= htmlspecialchars(get_paket_image_url($paket['foto_paket'] ?? '', '../')) ?>"
                         alt="<?= htmlspecialchars($paket['nama_paket']) ?>"
                         style="width: 72px; height: 56px; object-fit: cover; border-radius: 6px;">
                    <div>
                        <strong style="font-size: 15px; display: block;"><?= htmlspecialchars($paket['nama_paket']) ?></strong>
                        <span style="font-size: 12px; color: var(--text-secondary);">Kapasitas <?= htmlspecialchars($meta['kapasitas_label']) ?></span>
                    </div>
                </div>

                <div class="tvk-summary-row">
                    <span>Tanggal Ambil</span>
                    <strong style="color: var(--text-primary);"><?= tanggal_indo($booking['tanggal_naik']) ?></strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Tanggal Kembali</span>
                    <strong style="color: var(--text-primary);"><?= tanggal_indo($booking['tanggal_turun']) ?></strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Durasi Sewa</span>
                    <strong style="color: var(--text-primary);"><?= $jumlah_hari ?> hari</strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Harga Paket / Hari</span>
                    <strong style="color: var(--text-primary);"><?= rupiah($paket['harga']) ?></strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Subtotal</span>
                    <strong style="color: var(--text-primary);"><?= rupiah($subtotal) ?></strong>
                </div>

                <?php if ($diskon > 0): ?>
                <div class="tvk-summary-row" style="color: var(--status-green);">
                    <span>Voucher (<?= htmlspecialchars($booking['kode_promo']) ?>)</span>
                    <strong>- <?= rupiah($diskon) ?></strong>
                </div>
                <?php endif; ?>

                <div class="tvk-summary-total">
                    <span>Total Tagihan</span>
                    <span style="color: var(--primary-orange); font-size: 22px;"><?= rupiah($total_harga) ?></span>
                </div>

                <button type="submit" name="konfirmasi_final" class="tvk-btn tvk-btn-orange tvk-btn-lg" style="width: 100%; margin-top: 18px;">
                    Konfirmasi & Buat Pesanan
                </button>
                <a href="booking.php" class="tvk-btn tvk-btn-ghost" style="width: 100%; margin-top: 10px;">
                    ← Ubah Paket atau Tanggal
                </a>
            </aside>
        </div>
    </form>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>

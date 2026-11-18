<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'booking.php';
    set_flash('warning', 'Silakan Log In terlebih dahulu untuk melanjutkan pemesanan paket camping.');
    redirect('login.php');
}

$settings = get_interface_settings();
$user = get_user_data($_SESSION['user_id']);
$paket_list = fetch_all("SELECT * FROM paket ORDER BY id ASC");
$promo_list = get_promo_list();

// Pre-select dari parameter GET atau session booking sebelumnya
$pre_paket_id = isset($_GET['paket_id']) ? intval($_GET['paket_id']) : (int)($_SESSION['booking_data']['paket_id'] ?? ($paket_list[0]['id'] ?? 1));
$pre_tgl_naik = isset($_GET['tanggal_naik']) ? clean_input($_GET['tanggal_naik']) : ($_SESSION['booking_data']['tanggal_naik'] ?? date('Y-m-d'));
$pre_tgl_turun = isset($_GET['tanggal_turun']) ? clean_input($_GET['tanggal_turun']) : ($_SESSION['booking_data']['tanggal_turun'] ?? date('Y-m-d', strtotime('+2 days')));
$pre_promo = isset($_GET['kode_promo']) ? clean_input($_GET['kode_promo']) : ($_SESSION['booking_data']['kode_promo'] ?? '');

// Siapkan metadata JSON untuk semua paket agar preview di sisi klien instan
$paket_client_map = [];
foreach ($paket_list as $p) {
    $m = get_paket_metadata($p);
    $paket_client_map[$p['id']] = [
        'id' => (int)$p['id'],
        'nama' => $p['nama_paket'],
        'harga' => (float)$p['harga'],
        'deskripsi' => $p['deskripsi'],
        'img' => get_paket_image_url($p['foto_paket'] ?? '', '../'),
        'kapasitas' => $m['kapasitas_label'],
        'kategori_label' => $m['kategori_label'],
        'rating' => $m['rating'],
        'fasilitas' => $m['fasilitas'],
        'kuota' => cek_kuota($p['id'], $pre_tgl_naik)
    ];
}

$base_path = '../';
$active_page = 'booking';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Paket Camping — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="tvk-container">
    <!-- Stepper Alur Booking -->
    <div class="tvk-stepper" aria-label="Tahapan Pemesanan">
        <div class="tvk-step active">
            <span class="tvk-step-num">1</span>
            <span>Pilih Paket & Jadwal</span>
        </div>
        <div class="tvk-step-line"></div>
        <div class="tvk-step">
            <span class="tvk-step-num">2</span>
            <span>Konfirmasi Data Penyewa</span>
        </div>
        <div class="tvk-step-line"></div>
        <div class="tvk-step">
            <span class="tvk-step-num">3</span>
            <span>Pembayaran & E-Voucher</span>
        </div>
    </div>

    <form action="konfirmasi.php" method="POST" id="booking-form" onsubmit="return validateDatesBeforeSubmit()">
        <div class="tvk-checkout-layout">
            <!-- Kolom Kiri: Pilihan Paket, Jadwal & Promo -->
            <div style="display: grid; gap: 20px;">
                <div class="tvk-surface-box">
                    <span class="tvk-badge-blue">Langkah 1 dari 3</span>
                    <h1 style="font-size: 22px; font-weight: 800; margin-top: 6px; margin-bottom: 18px;">
                        Pilih Paket Camping & Tanggal Sewa
                    </h1>

                    <div class="tvk-form-group">
                        <label for="paket_select">Pilih Paket Perlengkapan</label>
                        <select name="paket_id" id="paket_select" required onchange="recalcBooking()">
                            <?php foreach ($paket_list as $paket): 
                                $m = get_paket_metadata($paket);
                            ?>
                                <option value="<?= $paket['id'] ?>" <?= $pre_paket_id === (int)$paket['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($paket['nama_paket']) ?> (Kapasitas <?= $m['kapasitas_label'] ?>) — <?= rupiah($paket['harga']) ?> / hari
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Kartu Preview Paket yang Dipilih -->
                    <div id="selected-paket-preview" style="background: var(--bg-light); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px; margin-bottom: 18px; display: grid; grid-template-columns: 160px 1fr; gap: 16px; align-items: center;">
                        <img id="prev_img" src="" alt="Preview Paket" style="width: 100%; height: 115px; object-fit: cover; border-radius: 8px;">
                        <div>
                            <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap; margin-bottom: 4px;">
                                <span id="prev_kat" class="tvk-badge-blue"></span>
                                <span id="prev_kuota" class="tvk-badge-status tvk-status-success" style="font-size:11px; padding:2px 8px;"></span>
                            </div>
                            <h3 id="prev_title" style="font-size: 17px; font-weight: 800;"></h3>
                            <p id="prev_desc" style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;"></p>
                            <div id="prev_tags" class="tvk-gear-tags" style="margin-top: 8px; margin-bottom: 0;"></div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="tvk-form-group" style="margin-bottom: 0;">
                            <label for="tanggal_naik">Tanggal Ambil / Mulai Sewa</label>
                            <input type="date" name="tanggal_naik" id="tanggal_naik" required
                                   min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($pre_tgl_naik) ?>"
                                   onchange="recalcBooking()">
                        </div>

                        <div class="tvk-form-group" style="margin-bottom: 0;">
                            <label for="tanggal_turun">Tanggal Kembali / Selesai Sewa</label>
                            <input type="date" name="tanggal_turun" id="tanggal_turun" required
                                   min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($pre_tgl_turun) ?>"
                                   onchange="recalcBooking()">
                        </div>
                    </div>
                </div>

                <!-- Box Voucher Promo -->
                <div class="tvk-surface-box">
                    <h2 style="font-size: 17px; font-weight: 800; margin-bottom: 6px;">Punya Kode Voucher Promo?</h2>
                    <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 14px;">
                        Klik salah satu kupon di bawah untuk memasang potongan harga otomatis:
                    </p>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px;">
                        <?php foreach ($promo_list as $pr): ?>
                            <button type="button" class="tvk-chip"
                                    onclick="document.getElementById('kode_promo').value='<?= htmlspecialchars($pr['kode']) ?>'; recalcBooking();">
                                <strong><?= htmlspecialchars($pr['kode']) ?></strong> (<?= htmlspecialchars($pr['judul']) ?>)
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <input type="text" name="kode_promo" id="kode_promo" class="tvk-input-control"
                               value="<?= htmlspecialchars($pre_promo) ?>"
                               placeholder="Masukkan kode promo (opsional, misal: RIMBAYUK)"
                               oninput="recalcBooking()" style="text-transform: uppercase;">
                        <button type="button" class="tvk-btn tvk-btn-outline-blue" onclick="recalcBooking()">
                            Gunakan
                        </button>
                    </div>
                    <div id="promo_feedback" style="font-size: 12px; font-weight: 700; margin-top: 8px;"></div>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan Harga Sticky -->
            <aside class="tvk-surface-box tvk-sticky-summary">
                <h2 style="font-size: 18px; font-weight: 800; padding-bottom: 12px; border-bottom: 1px solid var(--border-subtle); margin-bottom: 12px;">
                    Ringkasan Estimasi Biaya
                </h2>

                <div class="tvk-summary-row">
                    <span>Penyewa</span>
                    <strong style="color: var(--text-primary);"><?= htmlspecialchars($user['nama_lengkap']) ?></strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Paket Dipilih</span>
                    <strong id="sum_nama_paket" style="color: var(--primary-blue);">-</strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Harga Sewa / Hari</span>
                    <strong id="sum_harga_harian" style="color: var(--text-primary);">Rp 0</strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Durasi Penyewaan</span>
                    <strong id="sum_durasi" style="color: var(--text-primary);">1 hari</strong>
                </div>
                <div class="tvk-summary-row">
                    <span>Subtotal Sewa</span>
                    <strong id="sum_subtotal" style="color: var(--text-primary);">Rp 0</strong>
                </div>
                <div class="tvk-summary-row" id="sum_diskon_row" style="display: none; color: var(--status-green);">
                    <span>Potongan Voucher</span>
                    <strong id="sum_diskon">- Rp 0</strong>
                </div>

                <div class="tvk-summary-total">
                    <span>Total Pembayaran</span>
                    <span id="sum_total" style="color: var(--primary-orange); font-size: 22px;">Rp 0</span>
                </div>

                <button type="submit" class="tvk-btn tvk-btn-orange tvk-btn-lg" style="width: 100%; margin-top: 18px;">
                    Lanjut ke Konfirmasi Data →
                </button>
                <p style="font-size: 11px; color: var(--text-secondary); text-align: center; margin-top: 10px;">
                    Belum ada penagihan pada tahap ini. Anda dapat memeriksa kembali data di langkah berikutnya.
                </p>
            </aside>
        </div>
    </form>
</main>

<script>
const PAKET_DATA = <?= json_encode($paket_client_map) ?>;

function formatRp(num) {
    return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function calcPromoClient(code, subtotal) {
    const c = (code || '').trim().toUpperCase();
    if (!c) return { valid: false, discount: 0, msg: '' };
    if (c === 'RIMBAYUK') {
        if (subtotal < 120000) return { valid: false, discount: 0, msg: 'Minimal transaksi voucher RIMBAYUK adalah Rp 120.000' };
        return { valid: true, discount: 25000, msg: '✓ Voucher RIMBAYUK aktif! Hemat Rp 25.000' };
    }
    if (c === 'CAMPSERU') {
        if (subtotal < 150000) return { valid: false, discount: 0, msg: 'Minimal transaksi voucher CAMPSERU adalah Rp 150.000' };
        const d = Math.min(75000, Math.round(subtotal * 0.15));
        return { valid: true, discount: d, msg: `✓ Voucher CAMPSERU aktif! Hemat ${formatRp(d)}` };
    }
    if (c === 'WEEKENDHEMAT') {
        if (subtotal < 280000) return { valid: false, discount: 0, msg: 'Minimal transaksi voucher WEEKENDHEMAT adalah Rp 280.000' };
        return { valid: true, discount: 50000, msg: '✓ Voucher WEEKENDHEMAT aktif! Hemat Rp 50.000' };
    }
    return { valid: false, discount: 0, msg: '✕ Kode voucher tidak dikenali.' };
}

function recalcBooking() {
    const sel = document.getElementById('paket_select');
    const pid = sel.value;
    const p = PAKET_DATA[pid];
    if (!p) return;

    // Update preview card
    document.getElementById('prev_img').src = p.img;
    document.getElementById('prev_kat').textContent = `${p.kategori_label} • ${p.kapasitas}`;
    document.getElementById('prev_kuota').textContent = `Tersedia ${p.kuota} unit`;
    document.getElementById('prev_title').textContent = p.nama;
    document.getElementById('prev_desc').textContent = p.deskripsi;

    const tagsEl = document.getElementById('prev_tags');
    tagsEl.innerHTML = '';
    (p.fasilitas || []).forEach((f) => {
        const span = document.createElement('span');
        span.className = 'tvk-gear-tag';
        span.textContent = '✓ ' + f;
        tagsEl.appendChild(span);
    });

    // Dates
    const tgl1 = document.getElementById('tanggal_naik').value;
    const tgl2 = document.getElementById('tanggal_turun').value;
    let days = 1;
    if (tgl1 && tgl2) {
        const d1 = new Date(tgl1);
        const d2 = new Date(tgl2);
        const diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));
        days = diff > 0 ? diff : 1;
    }

    const subtotal = p.harga * days;
    const code = document.getElementById('kode_promo').value;
    const promoRes = calcPromoClient(code, subtotal);

    const fb = document.getElementById('promo_feedback');
    fb.textContent = promoRes.msg;
    fb.style.color = promoRes.valid ? 'var(--status-green)' : 'var(--status-red)';

    const diskonRow = document.getElementById('sum_diskon_row');
    if (promoRes.valid && promoRes.discount > 0) {
        diskonRow.style.display = 'flex';
        document.getElementById('sum_diskon').textContent = '- ' + formatRp(promoRes.discount);
    } else {
        diskonRow.style.display = 'none';
    }

    const finalTotal = Math.max(0, subtotal - promoRes.discount);
    document.getElementById('sum_nama_paket').textContent = `${p.nama} (${p.kapasitas})`;
    document.getElementById('sum_harga_harian').textContent = formatRp(p.harga);
    document.getElementById('sum_durasi').textContent = `${days} hari`;
    document.getElementById('sum_subtotal').textContent = formatRp(subtotal);
    document.getElementById('sum_total').textContent = formatRp(finalTotal);
}

function validateDatesBeforeSubmit() {
    const tgl1 = document.getElementById('tanggal_naik').value;
    const tgl2 = document.getElementById('tanggal_turun').value;
    if (tgl1 && tgl2 && new Date(tgl2) < new Date(tgl1)) {
        showToast('Tanggal kembali tidak boleh lebih awal dari tanggal ambil!');
        return false;
    }
    return true;
}

document.addEventListener('DOMContentLoaded', recalcBooking);
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>

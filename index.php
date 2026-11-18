<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$settings = get_interface_settings();
$paket_list = fetch_all("SELECT * FROM paket ORDER BY id ASC");
$promo_list = get_promo_list();

$active_omnibox_tab = 'tab-sewa';

// 1. Handle Pencarian Paket Tersedia berdasarkan Paket & Rentang Tanggal (Muncul dulu paket yang tersedia baru lanjut ke Checkout)
$show_hasil_cari = false;
$hasil_cari_paket = [];
$cari_paket_id = isset($_GET['cari_paket_id']) ? intval($_GET['cari_paket_id']) : 0;
$cari_tgl_naik = isset($_GET['tanggal_naik']) && $_GET['tanggal_naik'] !== '' ? clean_input($_GET['tanggal_naik']) : date('Y-m-d');
$cari_tgl_turun = isset($_GET['tanggal_turun']) && $_GET['tanggal_turun'] !== '' ? clean_input($_GET['tanggal_turun']) : date('Y-m-d', strtotime('+1 day'));

if (strtotime($cari_tgl_turun) <= strtotime($cari_tgl_naik)) {
    $cari_tgl_turun = date('Y-m-d', strtotime($cari_tgl_naik . ' +1 day'));
}
$cari_durasi_hari = hitung_hari($cari_tgl_naik, $cari_tgl_turun);

if (isset($_GET['aksi']) && $_GET['aksi'] === 'cari_paket') {
    $active_omnibox_tab = 'tab-sewa';
    $show_hasil_cari = true;

    foreach ($paket_list as $p) {
        if ($cari_paket_id === 0 || (int)$p['id'] === $cari_paket_id) {
            $sisa_kuota = cek_kuota($p['id'], $cari_tgl_naik);
            $p['sisa_kuota'] = $sisa_kuota;
            $p['total_estimasi'] = (float)$p['harga'] * $cari_durasi_hari;
            $hasil_cari_paket[] = $p;
        }
    }
}

// 2. Handle Cek Ketersediaan Kuota Bulanan
$show_ketersediaan = false;
$ketersediaan_data = [];
$selected_paket_id = isset($_POST['paket_id']) ? intval($_POST['paket_id']) : 0;
$selected_bulan = isset($_POST['bulan']) ? intval($_POST['bulan']) : (int)date('n');
$selected_tahun = isset($_POST['tahun']) ? intval($_POST['tahun']) : 2026;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cek_ketersediaan'])) {
    $active_omnibox_tab = 'tab-kuota';
    $where_clauses = ["MONTH(k.tanggal_ambil) = $selected_bulan", "YEAR(k.tanggal_ambil) = $selected_tahun"];
    if ($selected_paket_id > 0) {
        $where_clauses[] = "k.paket_id = $selected_paket_id";
    }
    $where_sql = implode(' AND ', $where_clauses);

    $query = "SELECT k.*, p.nama_paket, p.harga 
              FROM kuota k 
              JOIN paket p ON k.paket_id = p.id 
              WHERE $where_sql
              ORDER BY k.tanggal_ambil ASC, p.id ASC";
    $ketersediaan_data = fetch_all($query);
    $show_ketersediaan = true;
}

// 3. Handle Lacak Kode Booking Publik
$show_lacak = false;
$lacak_result = null;
$kode_dicari = '';
if (($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lacak_booking'])) || isset($_GET['lacak_kode'])) {
    $active_omnibox_tab = 'tab-lacak';
    $kode_dicari = escape(clean_input($_POST['kode_booking'] ?? $_GET['lacak_kode'] ?? ''));
    if ($kode_dicari !== '') {
        $lacak_result = fetch_single("SELECT o.*, p.nama_paket, p.harga, u.nama_lengkap 
                                      FROM orders o 
                                      JOIN paket p ON o.paket_id = p.id 
                                      JOIN users u ON o.user_id = u.id 
                                      WHERE o.kode_booking = '$kode_dicari'");
        $show_lacak = true;
    }
}

$bg_hero_url = get_bg_image_url($settings['background_home'] ?? '', '');
if (!$bg_hero_url) {
    $bg_hero_url = 'assets/images/backgrounds/background.webp';
}
$base_path = '';
$active_page = 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['nama_perusahaan']) ?> — Sewa Alat Camping & Perlengkapan Outdoor</title>
    <link rel="stylesheet" href="assets/css/style.css?v=6.0">
</head>
<body>

<!-- SATU KESATUAN SECTION LAYAR UTAMA (HERO + OMNIBOX + KUPON PENGGUNA BARU) -->
<div class="tvk-first-screen">
    <div class="tvk-hero-stage" style="background-image: url('<?= htmlspecialchars($bg_hero_url) ?>');">
        <div class="tvk-hero-natural-scrim"></div>

        <?php include 'includes/header.php'; ?>

        <div class="tvk-container tvk-hero-stage-inner" id="search-widget">
            <?php display_flash(); ?>

            <h1 class="tvk-hero-main-heading">Pilihan utama untuk jelajahi alam Indonesia</h1>

            <!-- TRAVELOKA SUPER OMNIBOX CARD (Disesuaikan dengan Paket & Layanan Rimba Rent) -->
            <div class="tvk-omnibox-card">
                <!-- Baris 1: Icon-Over-Text Tabs sesuai fitur Rimba Rent -->
                <div class="tvk-omnibox-tabs" role="tablist" focusgroup="tablist nomemory" aria-label="Layanan Rimba Rent">
                    <button type="button" role="tab" id="tab-sewa" class="tvk-omnibox-tab"
                            aria-selected="<?= $active_omnibox_tab === 'tab-sewa' ? 'true' : 'false' ?>"
                            <?= $active_omnibox_tab === 'tab-sewa' ? 'focusgroupstart' : '' ?>
                            onclick="switchOmniboxTab('tab-sewa')">
                        <span class="tvk-tab-svg-wrap"><?= tvk_icon('tent', 24) ?></span>
                        <span class="tvk-tab-label">Cari Paket Camping</span>
                    </button>

                    <button type="button" role="tab" id="tab-kuota" class="tvk-omnibox-tab"
                            aria-selected="<?= $active_omnibox_tab === 'tab-kuota' ? 'true' : 'false' ?>"
                            <?= $active_omnibox_tab === 'tab-kuota' ? 'focusgroupstart' : '' ?>
                            onclick="switchOmniboxTab('tab-kuota')">
                        <span class="tvk-tab-floating-badge">Real-Time!</span>
                        <span class="tvk-tab-svg-wrap"><?= tvk_icon('calendar', 24) ?></span>
                        <span class="tvk-tab-label">Cek Jadwal Bulanan</span>
                    </button>

                    <button type="button" role="tab" id="tab-lacak" class="tvk-omnibox-tab"
                            aria-selected="<?= $active_omnibox_tab === 'tab-lacak' ? 'true' : 'false' ?>"
                            <?= $active_omnibox_tab === 'tab-lacak' ? 'focusgroupstart' : '' ?>
                            onclick="switchOmniboxTab('tab-lacak')">
                        <span class="tvk-tab-svg-wrap"><?= tvk_icon('ticket', 24) ?></span>
                        <span class="tvk-tab-label">Lacak Kode Booking</span>
                    </button>

                    <a href="#katalog-section" class="tvk-omnibox-tab tvk-omnibox-link-tab">
                        <span class="tvk-tab-svg-wrap"><?= tvk_icon('backpack', 24) ?></span>
                        <span class="tvk-tab-label">Katalog Paket A–H</span>
                    </a>

                    <a href="#aturan-section" class="tvk-omnibox-tab tvk-omnibox-link-tab">
                        <span class="tvk-tab-svg-wrap"><?= tvk_icon('shield', 24) ?></span>
                        <span class="tvk-tab-label">Peraturan Sewa</span>
                    </a>
                </div>

                <!-- Panel 1: Cari Paket Camping (2 Kolom: Pilih Paket + Tanggal Ambil & Kembali + Tombol Cari) -->
                <div role="tabpanel" aria-labelledby="tab-sewa" <?= $active_omnibox_tab === 'tab-sewa' ? '' : 'hidden' ?>>
                    <div class="tvk-tabpanel-inner">
                        <!-- Pil Cepat Sesuai Paket Tersedia di Database Rimba Rent (Paket A s/d Paket H) -->
                        <div class="tvk-omnibox-subpills" role="group" aria-label="Pilihan Cepat Paket Rimba Rent">
                            <button type="button" class="tvk-subpill <?= $cari_paket_id === 0 ? 'active' : '' ?>"
                                    onclick="pickOmniboxPackagePill(this, 0)">
                                <span>Semua Paket</span>
                            </button>
                            <?php foreach ($paket_list as $p): 
                                $meta = get_paket_metadata($p);
                            ?>
                                <button type="button" class="tvk-subpill <?= $cari_paket_id === (int)$p['id'] ? 'active' : '' ?>"
                                        onclick="pickOmniboxPackagePill(this, <?= (int)$p['id'] ?>)">
                                    <?= tvk_icon('tent', 13) ?>
                                    <span><?= htmlspecialchars($p['nama_paket']) ?> (<?= htmlspecialchars($meta['kapasitas_label']) ?>)</span>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <form action="index.php#hasil-pencarian" method="GET" id="omnibox-booking-form">
                            <input type="hidden" name="aksi" value="cari_paket">
                            <input type="hidden" name="tanggal_naik" id="quick_tgl_naik" value="<?= htmlspecialchars($cari_tgl_naik) ?>">
                            <input type="hidden" name="tanggal_turun" id="quick_tgl_turun" value="<?= htmlspecialchars($cari_tgl_turun) ?>">

                            <div class="tvk-joined-labels tvk-joined-2col-labels">
                                <span>Pilih Paket Sewa Alat Camping</span>
                                <span>Tanggal Ambil & Pengembalian Alat</span>
                            </div>

                            <div class="tvk-joined-bar tvk-joined-2col-bar">
                                <!-- Kolom 1: Pilih Paket dari Database Rimba Rent -->
                                <div class="tvk-joined-cell">
                                    <span class="tvk-cell-icon"><?= tvk_icon('tent', 20) ?></span>
                                    <select name="cari_paket_id" id="quick_paket_id" class="tvk-joined-input" aria-label="Pilih Paket Camping" onchange="syncSubpillFromSelect(this.value)">
                                        <option value="0" <?= $cari_paket_id === 0 ? 'selected' : '' ?>>Semua Paket Tersedia (Paket A – Paket H)</option>
                                        <?php foreach ($paket_list as $p): 
                                            $meta = get_paket_metadata($p);
                                        ?>
                                            <option value="<?= $p['id'] ?>" <?= $cari_paket_id === (int)$p['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($p['nama_paket']) ?> (Untuk <?= $meta['kapasitas_label'] ?>) — <?= rupiah($p['harga']) ?>/hari
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Kolom 2: Trigger Kalender 2 Bulan ala Traveloka -->
                                <div class="tvk-joined-cell tvk-popover-anchor" id="date-cell-anchor">
                                    <button type="button" class="tvk-picker-trigger" id="date-picker-trigger" onclick="toggleOmniboxPopover('tvk-date-popover')" aria-expanded="false">
                                        <span class="tvk-cell-icon"><?= tvk_icon('calendar', 20) ?></span>
                                        <span id="date-picker-label" class="tvk-picker-text">Rab, 18 Nov - Kam, 19 Nov (1 hari)</span>
                                    </button>

                                    <!-- Popover Kalender 2 Bulan -->
                                    <div id="tvk-date-popover" class="tvk-omnibox-popover tvk-date-popover-box" hidden>
                                        <div class="tvk-pop-title">Pilih Tanggal Ambil & Pengembalian Alat</div>
                                        <div class="tvk-pop-date-summary">
                                            <div class="tvk-pop-date-col">
                                                <span class="tvk-pop-sub">Tanggal Ambil</span>
                                                <strong id="pop-checkin-text">Rab, 18 Nov 2026</strong>
                                            </div>
                                            <div class="tvk-pop-date-col">
                                                <span class="tvk-pop-sub">Tanggal Kembali</span>
                                                <strong id="pop-checkout-text">Kam, 19 Nov 2026</strong>
                                            </div>
                                        </div>
                                        <div class="tvk-dual-calendar" id="tvk-dual-calendar-mount"></div>
                                    </div>
                                </div>

                                <!-- Tombol Search Biru di Ujung Kanan -->
                                <button type="submit" class="tvk-joined-submit" aria-label="Cari Paket Tersedia">
                                    <?= tvk_icon('search', 22) ?>
                                </button>
                            </div>
                        </form>

                        <div class="tvk-omnibox-trusted">
                            <span>Trusted by</span>
                            <strong><?= strtoupper(htmlspecialchars($settings['nama_perusahaan'])) ?> OFFICIAL OUTDOOR PARTNER</strong>
                        </div>
                    </div>
                </div>

                <!-- Panel 2: Cek Jadwal & Kuota Bulanan -->
                <div role="tabpanel" aria-labelledby="tab-kuota" <?= $active_omnibox_tab === 'tab-kuota' ? '' : 'hidden' ?>>
                    <div class="tvk-tabpanel-inner">
                        <form method="POST" action="index.php#hasil-kuota">
                            <div class="tvk-joined-labels">
                                <span>Filter Paket Camping</span>
                                <span>Pilih Bulan Keberangkatan</span>
                                <span>Pilih Tahun</span>
                            </div>

                            <div class="tvk-joined-bar">
                                <div class="tvk-joined-cell">
                                    <span class="tvk-cell-icon"><?= tvk_icon('tent', 20) ?></span>
                                    <select name="paket_id" id="cek_paket_id" class="tvk-joined-input" aria-label="Filter Paket">
                                        <option value="0" <?= $selected_paket_id === 0 ? 'selected' : '' ?>>Semua Paket (Paket A - H)</option>
                                        <?php foreach ($paket_list as $p): 
                                            $meta = get_paket_metadata($p);
                                        ?>
                                            <option value="<?= $p['id'] ?>" <?= $selected_paket_id === (int)$p['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($p['nama_paket']) ?> (<?= $meta['kapasitas_label'] ?>) — <?= rupiah($p['harga']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="tvk-joined-cell">
                                    <span class="tvk-cell-icon"><?= tvk_icon('calendar', 20) ?></span>
                                    <select name="bulan" id="cek_bulan" class="tvk-joined-input" required aria-label="Pilih Bulan">
                                        <?php
                                        $nama_bulan = [
                                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                        ];
                                        foreach ($nama_bulan as $num => $label):
                                        ?>
                                            <option value="<?= $num ?>" <?= $selected_bulan === $num ? 'selected' : '' ?>>Bulan <?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="tvk-joined-cell">
                                    <span class="tvk-cell-icon"><?= tvk_icon('check-circle', 20) ?></span>
                                    <select name="tahun" id="cek_tahun" class="tvk-joined-input" aria-label="Pilih Tahun">
                                        <option value="2026" <?= $selected_tahun === 2026 ? 'selected' : '' ?>>Tahun 2026</option>
                                        <option value="2025" <?= $selected_tahun === 2025 ? 'selected' : '' ?>>Tahun 2025</option>
                                    </select>
                                </div>

                                <button type="submit" name="cek_ketersediaan" class="tvk-joined-submit" aria-label="Cek Kuota">
                                    <?= tvk_icon('search', 22) ?>
                                </button>
                            </div>
                        </form>

                        <div class="tvk-omnibox-trusted">
                            <span>Real-time Inventory System</span>
                            <strong>CEK KUOTA HARIAN TANPA LOGIN</strong>
                        </div>
                    </div>
                </div>

                <!-- Panel 3: Lacak Kode Booking -->
                <div role="tabpanel" aria-labelledby="tab-lacak" <?= $active_omnibox_tab === 'tab-lacak' ? '' : 'hidden' ?>>
                    <div class="tvk-tabpanel-inner">
                        <form method="POST" action="index.php#hasil-lacak">
                            <div class="tvk-joined-labels" style="grid-template-columns: 1fr;">
                                <span>Masukkan Kode Booking Resmi Anda (Contoh: SYWL-9D98BA7F)</span>
                            </div>

                            <div class="tvk-joined-bar" style="grid-template-columns: 1fr 56px;">
                                <div class="tvk-joined-cell">
                                    <span class="tvk-cell-icon"><?= tvk_icon('ticket', 20) ?></span>
                                    <input type="text" name="kode_booking" id="input_kode_booking" class="tvk-joined-input"
                                           value="<?= htmlspecialchars($kode_dicari) ?>"
                                           placeholder="Ketik kode booking SYWL-XXXXXXXX..." required>
                                </div>
                                <button type="submit" name="lacak_booking" class="tvk-joined-submit" aria-label="Lacak Pesanan">
                                    <?= tvk_icon('search', 22) ?>
                                </button>
                            </div>
                        </form>

                        <div class="tvk-omnibox-trusted">
                            <span>Instant E-Voucher Verification</span>
                            <strong>STATUS PEMBAYARAN REAL-TIME</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION KUPON PENGGUNA BARU (Menyatu dalam 1 kesatuan layar pertama) -->
    <section class="tvk-container tvk-first-screen-coupons" id="promo-section">
        <div class="tvk-section-head" style="margin-bottom: 14px;">
            <div>
                <h2 class="tvk-section-title">Kupon Pengguna Baru</h2>
                <p class="tvk-section-sub">Tersedia untuk pemesanan pertama Anda di <?= htmlspecialchars($settings['nama_perusahaan']) ?></p>
            </div>
        </div>

        <div class="tvk-coupon-grid">
            <?php
            $coupon_colors = ['#FF5E1F', '#00875A', '#0194F3'];
            foreach ($promo_list as $idx => $promo):
                $circle_bg = $coupon_colors[$idx % count($coupon_colors)];
            ?>
            <div class="tvk-coupon-card">
                <div class="tvk-coupon-top">
                    <div class="tvk-coupon-icon-circle" style="background: <?= $circle_bg ?>;">
                        <?= tvk_icon('percent', 16) ?>
                    </div>
                    <div style="flex: 1;">
                        <div class="tvk-coupon-title"><?= htmlspecialchars($promo['judul']) ?></div>
                        <div class="tvk-coupon-desc"><?= htmlspecialchars($promo['deskripsi']) ?></div>
                    </div>
                    <span class="tvk-coupon-info-icon" title="Berlaku untuk seluruh member"><?= tvk_icon('info', 16) ?></span>
                </div>

                <div class="tvk-coupon-divider"></div>

                <div class="tvk-coupon-footer">
                    <div class="tvk-coupon-code-wrap">
                        <?= tvk_icon('copy', 14) ?>
                        <span class="tvk-coupon-code"><?= htmlspecialchars($promo['kode']) ?></span>
                    </div>
                    <button type="button" class="tvk-btn-copy-pill" onclick="copyToClipboard('<?= htmlspecialchars($promo['kode']) ?>', 'Kode Voucher')">
                        Salin
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<!-- HASIL PENCARIAN PAKET TERSEDIA (Muncul dulu paket yang tersedia baru lanjut ke Checkout) -->
<?php if ($show_hasil_cari): ?>
<section class="tvk-container tvk-section" id="hasil-pencarian">
    <div class="tvk-surface-box" style="border: 2px solid var(--primary-blue);">
        <div class="tvk-section-head" style="margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--border-subtle);">
            <div>
                <span class="tvk-badge-blue">Hasil Pencarian Ketersediaan Paket</span>
                <h2 class="tvk-section-title" style="margin-top: 6px;">
                    Paket Tersedia untuk <?= tanggal_indo($cari_tgl_naik) ?> – <?= tanggal_indo($cari_tgl_turun) ?> (<?= $cari_durasi_hari ?> Hari)
                </h2>
                <p class="tvk-section-sub">
                    Silakan pilih paket yang tersedia di bawah ini untuk melanjutkan ke halaman Checkout & Pemesanan.
                </p>
            </div>
            <a href="index.php" class="tvk-btn tvk-btn-ghost tvk-btn-sm">Reset Pencarian</a>
        </div>

        <div class="tvk-search-results-list">
            <?php foreach ($hasil_cari_paket as $hp): 
                $hp_meta = get_paket_metadata($hp);
                $hp_img = get_paket_image_url($hp['foto_paket'] ?? '', '');
                $hp_kuota = (int)$hp['sisa_kuota'];
            ?>
            <div class="tvk-search-result-item">
                <div class="tvk-sri-thumb">
                    <img src="<?= htmlspecialchars($hp_img) ?>" alt="<?= htmlspecialchars($hp['nama_paket']) ?>">
                    <span class="tvk-thumb-badge-left"><?= htmlspecialchars($hp_meta['kapasitas_label']) ?></span>
                </div>

                <div class="tvk-sri-info">
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                        <h3 style="font-size: 18px; font-weight: 800; color: var(--text-primary);">
                            <?= htmlspecialchars($hp['nama_paket']) ?> — Kapasitas <?= htmlspecialchars($hp_meta['kapasitas_label']) ?>
                        </h3>
                        <span class="tvk-badge-status <?= $hp_kuota > 0 ? 'tvk-status-success' : 'tvk-status-danger' ?>">
                            <?= $hp_kuota > 0 ? 'Tersedia ' . $hp_kuota . ' Unit' : 'Kuota Penuh' ?>
                        </span>
                    </div>

                    <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 10px;">
                        <?= htmlspecialchars($hp['deskripsi']) ?>
                    </p>

                    <div class="tvk-gear-tags" style="margin-bottom: 0;">
                        <?php foreach ($hp_meta['fasilitas'] as $f_item): ?>
                            <span class="tvk-gear-tag">✓ <?= htmlspecialchars($f_item) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tvk-sri-Checkout">
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        Harga <?= rupiah($hp['harga']) ?> × <?= $cari_durasi_hari ?> hari
                    </div>
                    <div style="font-size: 22px; font-weight: 800; color: var(--primary-orange); margin-block: 2px 10px;">
                        <?= rupiah($hp['total_estimasi']) ?>
                    </div>

                    <div style="display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap;">
                        <button type="button" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm"
                                data-id="<?= $hp['id'] ?>"
                                data-nama="<?= htmlspecialchars($hp['nama_paket']) ?>"
                                data-harga-formatted="<?= rupiah($hp['harga']) ?> / hari"
                                data-harga-asli-formatted="<?= rupiah($hp_meta['harga_asli']) ?>"
                                data-kapasitas="<?= htmlspecialchars($hp_meta['kapasitas_label']) ?>"
                                data-kategori-label="<?= htmlspecialchars($hp_meta['kategori_label']) ?>"
                                data-rating="<?= htmlspecialchars($hp_meta['rating']) ?>"
                                data-reviews="<?= htmlspecialchars((string)$hp_meta['review_count']) ?>"
                                data-deskripsi="<?= htmlspecialchars($hp['deskripsi']) ?>"
                                data-img="<?= htmlspecialchars($hp_img) ?>"
                                data-kuota="<?= $hp_kuota ?>"
                                data-fasilitas='<?= htmlspecialchars(json_encode($hp_meta['fasilitas']), ENT_QUOTES, 'UTF-8') ?>'
                                onclick="openPaketDetailModal(this)">
                            Detail
                        </button>

                        <?php if ($hp_kuota > 0): ?>
                            <a href="user/booking.php?paket_id=<?= $hp['id'] ?>&tanggal_naik=<?= urlencode($cari_tgl_naik) ?>&tanggal_turun=<?= urlencode($cari_tgl_turun) ?>"
                               class="tvk-btn tvk-btn-orange tvk-btn-sm">
                                Pilih & Lanjut Checkout →
                            </a>
                        <?php else: ?>
                            <button type="button" class="tvk-btn tvk-btn-ghost tvk-btn-sm" disabled>Habis</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- HASIL CEK KETERSEDIAAN KUOTA BULANAN -->
<?php if ($show_ketersediaan): ?>
<section class="tvk-container tvk-section" id="hasil-kuota">
    <div class="tvk-surface-box">
        <div class="tvk-section-head" style="margin-bottom: 16px;">
            <div>
                <span class="tvk-badge-blue">Jadwal & Kuota Real-Time</span>
                <h2 class="tvk-section-title" style="margin-top: 6px;">
                    Ketersediaan Paket Bulan <?= $nama_bulan[$selected_bulan] ?? '' ?> <?= $selected_tahun ?>
                </h2>
            </div>
            <span class="tvk-text-secondary">Menampilkan <strong><?= count($ketersediaan_data) ?></strong> jadwal keberangkatan</span>
        </div>

        <?php if (count($ketersediaan_data) > 0): ?>
            <div tabindex="0" role="region" aria-labelledby="kuota-table-caption" class="table-wrapper">
                <table class="tvk-table">
                    <caption id="kuota-table-caption">Daftar Kuota Paket Camping Tersedia</caption>
                    <thead>
                        <tr>
                            <th>Nama Paket</th>
                            <th>Tanggal Ambil</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Harga / Hari</th>
                            <th>Sisa Kuota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ketersediaan_data as $k): 
                            $sisa = max(0, (int)$k['kuota_total'] - (int)$k['kuota_terpakai']);
                        ?>
                        <tr>
                            <th><?= htmlspecialchars($k['nama_paket']) ?></th>
                            <td><?= tanggal_indo($k['tanggal_ambil']) ?></td>
                            <td><?= tanggal_indo($k['tanggal_kembali']) ?></td>
                            <td style="font-weight:700; color:var(--primary-orange);"><?= rupiah($k['harga']) ?></td>
                            <td>
                                <span class="tvk-badge-status <?= $sisa > 3 ? 'tvk-status-success' : ($sisa > 0 ? 'tvk-status-warning' : 'tvk-status-danger') ?>">
                                    <?= $sisa > 0 ? $sisa . ' Unit Tersedia' : 'Habis' ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($sisa > 0): ?>
                                    <a href="user/booking.php?paket_id=<?= $k['paket_id'] ?>&tanggal_naik=<?= urlencode($k['tanggal_ambil']) ?>&tanggal_turun=<?= urlencode($k['tanggal_kembali']) ?>"
                                       class="tvk-btn tvk-btn-orange tvk-btn-sm">
                                        Lanjut Checkout
                                    </a>
                                <?php else: ?>
                                    <span style="color:var(--text-muted); font-size:12px;">Penuh</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 32px;">
                <p style="font-size: 16px; color: var(--text-secondary); margin-bottom: 14px;">
                    Seluruh tanggal pada bulan ini tersedia dengan kuota reguler (12 paket/hari).
                </p>
                <a href="user/booking.php<?= $selected_paket_id ? '?paket_id=' . $selected_paket_id : '' ?>" class="tvk-btn tvk-btn-orange">
                    Lanjut Pilih Tanggal Bebas di Halaman Booking
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- HASIL LACAK KODE BOOKING -->
<?php if ($show_lacak): ?>
<section class="tvk-container tvk-section" id="hasil-lacak">
    <div class="tvk-surface-box">
        <?php if ($lacak_result): ?>
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
                <div>
                    <span class="tvk-badge-blue">Hasil Pelacakan E-Booking</span>
                    <h3 style="font-size:20px; font-weight:800; margin-top:6px;">
                        Kode Booking: <span style="font-family:monospace; color:var(--primary-blue);"><?= htmlspecialchars($lacak_result['kode_booking']) ?></span>
                    </h3>
                    <p style="color:var(--text-secondary); font-size:14px; margin-top:4px;">
                        Pemesan: <strong><?= htmlspecialchars($lacak_result['nama_lengkap']) ?></strong> • Paket: <strong><?= htmlspecialchars($lacak_result['nama_paket']) ?></strong>
                    </p>
                    <p style="color:var(--text-secondary); font-size:13px; margin-top:4px;">
                        Jadwal Sewa: <?= tanggal_indo($lacak_result['tanggal_naik']) ?> s/d <?= tanggal_indo($lacak_result['tanggal_turun']) ?>
                    </p>
                </div>
                <div style="text-align:right;">
                    <?php
                    $st = $lacak_result['status_pembayaran'];
                    $st_class = $st === 'Lunas' ? 'tvk-status-success' : ($st === 'Menunggu Verifikasi' ? 'tvk-status-warning' : 'tvk-status-danger');
                    ?>
                    <span class="tvk-badge-status <?= $st_class ?>"><?= htmlspecialchars($st) ?></span>
                    <div style="font-size:22px; font-weight:800; color:var(--primary-orange); margin-top:8px;">
                        <?= rupiah($lacak_result['total_harga']) ?>
                    </div>
                    <div style="margin-top:10px;">
                        <a href="user/status.php?kode=<?= urlencode($lacak_result['kode_booking']) ?>" class="tvk-btn tvk-btn-primary tvk-btn-sm">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:20px;">
                <p style="color:var(--status-red); font-weight:700;">Kode booking "<?= htmlspecialchars($kode_dicari) ?>" tidak ditemukan.</p>
                <p style="font-size:13px; color:var(--text-secondary); margin-top:4px;">Pastikan format kode sesuai (contoh: SYWL-9D98BA7F).</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- SECTION KATALOG PAKET (Disesuaikan dengan Paket A - Paket H Rimba Rent) -->
<section class="tvk-container tvk-section" id="katalog-section">
    <div class="tvk-section-head">
        <div>
            <h2 class="tvk-section-title">Katalog Paket Camping <?= htmlspecialchars($settings['nama_perusahaan']) ?></h2>
            <p class="tvk-section-sub">Daftar lengkap paket perlengkapan camping beserta kapasitas orang dan rincian alat di dalamnya.</p>
        </div>
    </div>

    <!-- Filter Chips Berdasarkan Paket & Kapasitas Rimba Rent -->
    <div class="tvk-filter-bar">
        <div class="tvk-chip-group" role="group" aria-label="Filter paket Rimba Rent">
            <button type="button" class="tvk-chip active" data-filter="all" onclick="filterPaketByCategory('all')">
                Semua Paket (<?= count($paket_list) ?>)
            </button>
            <button type="button" class="tvk-chip" data-filter="couple" onclick="filterPaketByCategory('couple')">
                Paket A (2 Orang)
            </button>
            <button type="button" class="tvk-chip" data-filter="standar" onclick="filterPaketByCategory('standar')">
                Paket B & C (3–4 Orang)
            </button>
            <button type="button" class="tvk-chip" data-filter="keluarga" onclick="filterPaketByCategory('keluarga')">
                Paket D & E (5–6 Orang)
            </button>
            <button type="button" class="tvk-chip" data-filter="ekspedisi" onclick="filterPaketByCategory('ekspedisi')">
                Paket F, G & H (7–10 Orang)
            </button>
        </div>

        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <input type="search" id="catalog-search-input" class="tvk-input-control"
                   style="width:210px; padding:8px 12px; font-size:13px;"
                   placeholder="Cari Paket A, tenda, kompor..." oninput="applyCatalogFilters()" aria-label="Cari nama paket atau alat">

            <select id="catalog-sort-select" class="tvk-input-control"
                    style="width:185px; padding:8px 12px; font-size:13px;"
                    onchange="applyCatalogFilters()" aria-label="Urutkan paket">
                <option value="default">Urutkan: Paket A – H</option>
                <option value="price_asc">Harga: Termurah</option>
                <option value="price_desc">Harga: Tertinggi</option>
                <option value="rating_desc">Rating: Tertinggi</option>
            </select>
        </div>
    </div>

    <!-- Grid Kartu Paket -->
    <div class="tvk-paket-grid" id="paket-catalog-grid">
        <?php foreach ($paket_list as $paket):
            $meta = get_paket_metadata($paket);
            $img_url = get_paket_image_url($paket['foto_paket'] ?? '', '');
            $sisa_hari_ini = cek_kuota($paket['id'], date('Y-m-d'));
        ?>
        <article class="tvk-paket-card"
                 data-kategori="<?= htmlspecialchars($meta['kategori']) ?>"
                 data-nama="<?= htmlspecialchars($paket['nama_paket']) ?>"
                 data-deskripsi="<?= htmlspecialchars($paket['deskripsi']) ?>"
                 data-harga="<?= (float)$paket['harga'] ?>"
                 data-rating="<?= (float)$meta['rating'] ?>">
            <div class="tvk-paket-thumb">
                <img src="<?= htmlspecialchars($img_url) ?>" alt="<?= htmlspecialchars($paket['nama_paket']) ?>" loading="lazy">
                <span class="tvk-thumb-badge-left">
                    <?= tvk_icon('users', 13) ?>
                    <span><?= htmlspecialchars($meta['kapasitas_label']) ?></span>
                </span>
                <span class="tvk-thumb-badge-right">Hemat <?= $meta['hemat_persen'] ?>%</span>
            </div>

            <div class="tvk-paket-body">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                    <span style="font-size:11px; font-weight:700; color:var(--primary-blue); text-transform:uppercase;">
                        Kapasitas <?= htmlspecialchars($meta['kapasitas_label']) ?>
                    </span>
                    <span style="font-size:11px; font-weight:700; color:var(--status-green);">
                        Tersedia (<?= $sisa_hari_ini ?> unit)
                    </span>
                </div>

                <h3 class="tvk-paket-title"><?= htmlspecialchars($paket['nama_paket']) ?></h3>

                <div class="tvk-rating-row">
                    <span class="tvk-rating-score">
                        <?= tvk_icon('star', 12) ?>
                        <span><?= $meta['rating'] ?>/10</span>
                    </span>
                    <span class="tvk-rating-reviews">(<?= $meta['review_count'] ?> ulasan)</span>
                </div>

                <div class="tvk-gear-tags">
                    <?php foreach (array_slice($meta['fasilitas'], 0, 3) as $fas): ?>
                        <span class="tvk-gear-tag"><?= htmlspecialchars($fas) ?></span>
                    <?php endforeach; ?>
                    <?php if (count($meta['fasilitas']) > 3): ?>
                        <span class="tvk-gear-tag">+<?= count($meta['fasilitas']) - 3 ?> alat lainnya</span>
                    <?php endif; ?>
                </div>

                <div class="tvk-price-block">
                    <div class="tvk-price-strike"><?= rupiah($meta['harga_asli']) ?></div>
                    <div>
                        <span class="tvk-price-main"><?= rupiah($paket['harga']) ?></span>
                        <span class="tvk-price-unit">/ hari</span>
                    </div>
                </div>

                <div class="tvk-paket-actions">
                    <button type="button" class="tvk-btn tvk-btn-outline-blue tvk-btn-sm"
                            data-id="<?= $paket['id'] ?>"
                            data-nama="<?= htmlspecialchars($paket['nama_paket']) ?>"
                            data-harga-formatted="<?= rupiah($paket['harga']) ?> / hari"
                            data-harga-asli-formatted="<?= rupiah($meta['harga_asli']) ?>"
                            data-kapasitas="<?= htmlspecialchars($meta['kapasitas_label']) ?>"
                            data-kategori-label="<?= htmlspecialchars($meta['kategori_label']) ?>"
                            data-rating="<?= htmlspecialchars($meta['rating']) ?>"
                            data-reviews="<?= htmlspecialchars((string)$meta['review_count']) ?>"
                            data-deskripsi="<?= htmlspecialchars($paket['deskripsi']) ?>"
                            data-img="<?= htmlspecialchars($img_url) ?>"
                            data-kuota="<?= $sisa_hari_ini ?>"
                            data-fasilitas='<?= htmlspecialchars(json_encode($meta['fasilitas']), ENT_QUOTES, 'UTF-8') ?>'
                            onclick="openPaketDetailModal(this)">
                        Detail
                    </button>
                    <a href="user/booking.php?paket_id=<?= $paket['id'] ?>" class="tvk-btn tvk-btn-orange tvk-btn-sm">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <div id="catalog-empty-notice" class="tvk-surface-box" style="display:none; text-align:center; margin-top:20px;">
        <p style="font-size:16px; font-weight:700;">Tidak ada paket yang cocok dengan filter pencarian Anda.</p>
        <button type="button" class="tvk-btn tvk-btn-primary tvk-btn-sm" style="margin-top:12px;" onclick="document.getElementById('catalog-search-input').value=''; filterPaketByCategory('all');">
            Reset Filter Katalog
        </button>
    </div>
</section>

<!-- SECTION DESTINASI CAMPING POPULER (desain.md Section 3.5) -->
<section class="tvk-container tvk-section" id="destinasi-section">
    <div class="tvk-section-head">
        <div>
            <h2 class="tvk-section-title">Destinasi Camping & Pendakian Populer</h2>
            <p class="tvk-section-sub">Spot berkemah favorit yang paling sering dikunjungi pelanggan <?= htmlspecialchars($settings['nama_perusahaan']) ?></p>
        </div>
    </div>

    <div class="tvk-dest-grid">
        <a href="#katalog-section" class="tvk-dest-card">
            <img src="assets/images/paket/paket-a.svg" alt="Segara Anak Rinjani" class="tvk-dest-bg" loading="lazy">
            <div class="tvk-dest-info">
                <span class="tvk-strip-badge">LOMBOK • NTB</span>
                <h3>Danau Segara Anak Rinjani</h3>
                <p>Rekomendasi: Paket E / Paket H Ekspedisi</p>
            </div>
        </a>
        <a href="#katalog-section" class="tvk-dest-card">
            <img src="assets/images/paket/paket-c.svg" alt="Ranca Upas Ciwidey" class="tvk-dest-bg" loading="lazy">
            <div class="tvk-dest-info">
                <span class="tvk-strip-badge" style="background:#00875A;">BANDUNG SELATAN</span>
                <h3>Ranca Upas Smart Camp</h3>
                <p>Rekomendasi: Paket C / Paket D Family</p>
            </div>
        </a>
        <a href="#katalog-section" class="tvk-dest-card">
            <img src="assets/images/paket/paket-b.svg" alt="Gunung Papandayan" class="tvk-dest-bg" loading="lazy">
            <div class="tvk-dest-info">
                <span class="tvk-strip-badge" style="background:#0194F3;">GARUT • JAWA BARAT</span>
                <h3>Hutan Mati Gn. Papandayan</h3>
                <p>Rekomendasi: Paket A / Paket B Standar</p>
            </div>
        </a>
        <a href="#katalog-section" class="tvk-dest-card">
            <img src="assets/images/paket/paket-f.svg" alt="Pine Forest Lembang" class="tvk-dest-bg" loading="lazy">
            <div class="tvk-dest-info">
                <span class="tvk-strip-badge" style="background:#7E22CE;">LEMBANG • BANDUNG</span>
                <h3>Pine Forest Exclusive Camp</h3>
                <p>Rekomendasi: Paket F / Paket G Deluxe</p>
            </div>
        </a>
    </div>
</section>

<!-- SECTION VALUE PROPOSITION (Tanpa Ikon, Tipografi Bersih & Rapi) -->
<section class="tvk-container tvk-section">
    <div class="tvk-section-head">
        <div>
            <h2 class="tvk-section-title">Mengapa Sewa di <?= htmlspecialchars($settings['nama_perusahaan']) ?>?</h2>
            <p class="tvk-section-sub">Standar layanan terpercaya untuk kenyamanan dan keamanan petualangan Anda</p>
        </div>
    </div>

    <div class="tvk-vp-grid-textonly">
        <div class="tvk-vp-text-card">
            <span class="tvk-vp-num">01</span>
            <h3>Alat Higienis & Terawat</h3>
            <p>Setiap tenda, sleeping bag, dan alat masak selalu dicuci, disterilisasi, dan diperiksa kelengkapannya sebelum diserahkan kepada penyewa.</p>
        </div>
        <div class="tvk-vp-text-card">
            <span class="tvk-vp-num">02</span>
            <h3>Cek Kuota & Booking Instan</h3>
            <p>Tidak perlu khawatir kehabisan stok di hari keberangkatan. Cek ketersediaan kuota secara transparan dan dapatkan Kode Booking resmi seketika.</p>
        </div>
        <div class="tvk-vp-text-card">
            <span class="tvk-vp-num">03</span>
            <h3>Beragam Pilihan Pembayaran</h3>
            <p>Kemudahan bertransaksi melalui transfer Bank BCA, BRI, Mandiri, dompet digital DANA dan OVO, hingga scan instan menggunakan QRIS resmi.</p>
        </div>
        <div class="tvk-vp-text-card">
            <span class="tvk-vp-num">04</span>
            <h3>Jaminan Perlengkapan Waterproof</h3>
            <p>Seluruh paket menggunakan tenda double-layer tahan cuaca ekstrem dan hujan deras agar waktu istirahat Anda di alam terbuka tetap aman.</p>
        </div>
    </div>
</section>

<!-- SECTION TENTANG PERUSAHAAN & PERATURAN SEWA -->
<section class="tvk-container tvk-section" id="about">
    <div class="tvk-info-split">
        <div class="tvk-surface-box">
            <span class="tvk-badge-blue">Profil Perusahaan</span>
            <h2 class="tvk-section-title" style="margin-top:8px; margin-bottom:14px;">Tentang <?= htmlspecialchars($settings['nama_perusahaan']) ?></h2>
            <p style="color:var(--text-secondary); line-height:1.75; margin-bottom:18px;">
                <?= nl2br(htmlspecialchars($settings['deskripsi_perusahaan'])) ?>
            </p>
            <div style="border-radius:var(--radius-md); overflow:hidden; height:220px; border:1px solid var(--border-color);">
                <img src="<?= htmlspecialchars($bg_hero_url) ?>" alt="<?= htmlspecialchars($settings['nama_perusahaan']) ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>

        <div class="tvk-surface-box" id="aturan-section">
            <span class="tvk-badge-blue" style="background:var(--primary-orange-light); color:var(--primary-orange);">Ketentuan Resmi</span>
            <h2 class="tvk-section-title" style="margin-top:8px; margin-bottom:14px;">Peraturan & Ketentuan Sewa</h2>
            <p style="color:var(--text-secondary); font-size:14px;">
                Demi kenyamanan bersama, setiap penyewa wajib mematuhi ketentuan berikut:
            </p>
            <ul class="tvk-rule-list">
                <?php
                $peraturan = explode("\n", (string)$settings['peraturan_sewa']);
                foreach ($peraturan as $aturan):
                    $clean_aturan = trim($aturan);
                    if ($clean_aturan !== ''):
                ?>
                    <li class="tvk-rule-item">
                        <span class="tvk-rule-check"><?= tvk_icon('check', 16) ?></span>
                        <span><?= htmlspecialchars($clean_aturan) ?></span>
                    </li>
                <?php
                    endif;
                endforeach;
                ?>
            </ul>
        </div>
    </div>
</section>

<!-- NATIVE MODAL DIALOG: DETAIL PAKET (modern-web-guidance: dialog) -->
<dialog id="paket-detail-dialog" class="tvk-dialog" closedby="any" aria-labelledby="detail-modal-title">
    <div class="tvk-dialog-header">
        <div>
            <span class="tvk-badge-blue" id="detail-modal-category">Kategori Paket</span>
            <h2 id="detail-modal-title">Detail Paket Camping</h2>
        </div>
        <button type="button" class="tvk-dialog-close" onclick="closeModalById('paket-detail-dialog')" aria-label="Tutup detail paket">✕</button>
    </div>
    <div class="tvk-dialog-body">
        <div style="border-radius:var(--radius-md); overflow:hidden; height:210px; margin-bottom:16px; background:var(--navy-blue);">
            <img id="detail-modal-img" src="" alt="" style="width:100%; height:100%; object-fit:cover;">
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
            <span id="detail-modal-rating" style="font-size:13px; font-weight:700; color:var(--primary-blue);"></span>
            <span id="detail-modal-kuota" class="tvk-badge-status tvk-status-success"></span>
        </div>

        <p id="detail-modal-desc" style="color:var(--text-secondary); font-size:14px; margin-bottom:16px;"></p>

        <h4 style="font-size:14px; font-weight:800; margin-bottom:8px;">Daftar Perlengkapan di Dalam Paket:</h4>
        <ul id="detail-modal-fasilitas" class="tvk-rule-list" style="margin-bottom:18px;"></ul>

        <div style="background:var(--bg-light); padding:16px; border-radius:var(--radius-md); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <div id="detail-modal-strike" class="tvk-price-strike"></div>
                <div id="detail-modal-price" class="tvk-price-main"></div>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button" class="tvk-btn tvk-btn-ghost" onclick="closeModalById('paket-detail-dialog')">Tutup</button>
                <a id="detail-modal-book-link" href="user/booking.php" class="tvk-btn tvk-btn-orange">
                    Pesan Paket Ini
                </a>
            </div>
        </div>
    </div>
</dialog>

<?php include 'includes/footer.php'; ?>
</body>
</html>

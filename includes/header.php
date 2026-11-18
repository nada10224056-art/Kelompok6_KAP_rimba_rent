<?php
/**
 * Shared Header & Top Navigation Bar (Authentic Traveloka UI - desain.md)
 */
if (!isset($base_path)) {
    $base_path = '';
}
if (!isset($active_page)) {
    $active_page = 'home';
}
if (!isset($settings)) {
    $settings = get_interface_settings();
}

// Handle form Kirim Pesan / Bantuan dari Modal di halaman mana saja
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pesan_publik'])) {
    $nama_pengirim = escape(clean_input($_POST['nama_pengirim'] ?? ''));
    $email_pengirim = escape(clean_input($_POST['email_pengirim'] ?? ''));
    $isi_pesan = escape(clean_input($_POST['isi_pesan'] ?? ''));

    if ($nama_pengirim && $email_pengirim && $isi_pesan) {
        $ins = query("INSERT INTO pesan (nama, email, pesan, status) VALUES ('$nama_pengirim', '$email_pengirim', '$isi_pesan', 'Belum Dibaca')");
        if ($ins) {
            set_flash('success', 'Pesan Anda telah terkirim! Tim layanan pelanggan Rimba Rent akan segera menghubungi Anda.');
        } else {
            set_flash('error', 'Gagal mengirim pesan. Silakan coba beberapa saat lagi.');
        }
    } else {
        set_flash('warning', 'Mohon lengkapi nama, email, dan isi pesan Anda.');
    }
    $redirect_back = $_SERVER['REQUEST_URI'] ?: ($base_path . 'index.php');
    redirect($redirect_back);
}

$brand_word = strtolower(str_replace(' ', '', htmlspecialchars($settings['nama_perusahaan'] ?? 'rimbarent')));
$is_hero_transparent = ($active_page === 'home');
?>
<!-- Sticky Main Header (Traveloka Authentic Header) -->
<header class="tvk-header <?= $is_hero_transparent ? 'tvk-header-over-hero' : 'tvk-header-solid' ?>" id="site-header">
    <div class="tvk-header-corner-shape" aria-hidden="true"></div>

    <!-- Baris Atas: Main Nav (z-index lebih tinggi dari subnav agar dropdown user tidak pernah tertimpa) -->
    <div class="tvk-container tvk-navbar-main">
        <a href="<?= $base_path ?>index.php" class="tvk-brand">
            <span class="tvk-brand-wordmark"><?= $brand_word ?></span>
            <svg class="tvk-brand-bird" viewBox="0 0 28 24" width="24" height="20" fill="none" aria-hidden="true">
                <path d="M26.5 3.5C21.5 4.2 17.2 7.4 14.5 11.2C11.8 8.2 7.2 6.5 2 7.5C6.2 10.2 9.4 13.8 11.2 18.5C13.8 15.8 17.5 14.5 22.5 15C19.2 12.2 19.5 8.5 26.5 3.5Z" fill="currentColor"/>
            </svg>
        </a>

        <!-- Menu Navigasi Kanan Atas (Tanpa dropdown pada IDR | ID dan Bantuan) -->
        <nav class="tvk-nav-links" aria-label="Navigasi Utama">
            <span class="tvk-flag-item">
                <span class="tvk-id-flag" aria-hidden="true"></span>
                <span>IDR | ID</span>
            </span>

            <a href="<?= $base_path ?>index.php#promo-section" class="tvk-nav-item">
                <span class="tvk-promo-badge-icon" aria-hidden="true">%</span>
                <span>Promo</span>
            </a>

            <a href="<?= $base_path ?>index.php#katalog-section" class="tvk-nav-item" <?= $active_page === 'home' ? 'aria-current="page"' : '' ?>>
                <span>Katalog Paket</span>
            </a>

            <a href="<?= $base_path ?>index.php#search-widget" class="tvk-nav-item" onclick="if(window.switchOmniboxTab){switchOmniboxTab('tab-kuota');}">
                <span>Cek Kuota</span>
            </a>

            <button type="button" class="tvk-nav-item tvk-nav-btn-link" onclick="openModalById('contact-dialog')">
                <span>Bantuan</span>
            </button>

            <a href="<?= $base_path ?>user/status.php" class="tvk-nav-item" <?= $active_page === 'status' ? 'aria-current="page"' : '' ?>>
                <span>Pesanan</span>
            </a>
        </nav>

        <!-- Action Buttons Kanan -->
        <div class="tvk-auth-actions">
            <?php if (is_logged_in()): ?>
                <a href="<?= $base_path ?>user/booking.php" class="tvk-btn tvk-btn-primary tvk-btn-pill tvk-btn-sm" <?= $active_page === 'booking' ? 'aria-current="page"' : '' ?>>
                    Sewa Paket
                </a>
                <div class="tvk-user-menu">
                    <button type="button" class="tvk-user-trigger" onclick="this.parentElement.classList.toggle('open')" aria-expanded="false">
                        <span class="tvk-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></span>
                        <span class="tvk-user-name"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Member') ?></span>
                        <?= tvk_icon('chevron-down', 14) ?>
                    </button>
                    <div class="tvk-user-dropdown">
                        <div class="tvk-dropdown-header">
                            <strong class="tvk-dropdown-user-title"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></strong>
                            <small>Rimba Priority Member</small>
                        </div>
                        <a href="<?= $base_path ?>user/booking.php"><?= tvk_icon('tent', 16) ?> Booking Paket Baru</a>
                        <a href="<?= $base_path ?>user/status.php"><?= tvk_icon('ticket', 16) ?> Pesanan Saya</a>
                        <button type="button" onclick="openModalById('contact-dialog')"><?= tvk_icon('chat', 16) ?> Pusat Bantuan</button>
                        <hr>
                        <a href="<?= $base_path ?>user/logout.php" class="tvk-logout-link"><?= tvk_icon('logout', 16) ?> Keluar (Logout)</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= $base_path ?>user/login.php" class="tvk-btn tvk-btn-login-pill" <?= $active_page === 'login' ? 'aria-current="page"' : '' ?>>
                    <?= tvk_icon('user', 15) ?>
                    <span>Log In</span>
                </a>
                <a href="<?= $base_path ?>user/register.php" class="tvk-btn tvk-btn-register-pill" <?= $active_page === 'register' ? 'aria-current="page"' : '' ?>>
                    Daftar
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Baris Bawah: Category Sub-nav -->
    <div class="tvk-subnav-bar">
        <div class="tvk-container tvk-subnav-inner">
            <a href="<?= $base_path ?>index.php#katalog-section" class="tvk-subnav-link" onclick="if(window.filterPaketByCategory){filterPaketByCategory('all');}">
                Semua Paket Camping
            </a>
            <a href="<?= $base_path ?>index.php#katalog-section" class="tvk-subnav-link" onclick="if(window.filterPaketByCategory){filterPaketByCategory('couple');}">
                Couple Camp (2 Orang)
            </a>
            <a href="<?= $base_path ?>index.php#katalog-section" class="tvk-subnav-link" onclick="if(window.filterPaketByCategory){filterPaketByCategory('standar');}">
                Standar Group (3-4 Orang)
            </a>
            <a href="<?= $base_path ?>index.php#katalog-section" class="tvk-subnav-link" onclick="if(window.filterPaketByCategory){filterPaketByCategory('keluarga');}">
                Family & Team (5-6 Orang)
            </a>
            <a href="<?= $base_path ?>index.php#katalog-section" class="tvk-subnav-link" onclick="if(window.filterPaketByCategory){filterPaketByCategory('ekspedisi');}">
                Ekspedisi Besar (7-10 Orang)
            </a>
            <a href="<?= $base_path ?>index.php#aturan-section" class="tvk-subnav-link">
                Peraturan Sewa
            </a>
            <a href="<?= $base_path ?>index.php#about" class="tvk-subnav-link">
                Tentang Kami
            </a>
        </div>
    </div>
</header>

<?php if (!$is_hero_transparent): ?>
<div class="tvk-container">
    <?php display_flash(); ?>
</div>
<?php endif; ?>

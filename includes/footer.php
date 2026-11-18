<?php
/**
 * Shared Footer, SEO Directory, Contact Dialog & Mobile Bottom Nav (Traveloka UI - desain.md)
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
$current_user_data = is_logged_in() ? get_user_data($_SESSION['user_id']) : null;
$brand_word = strtolower(str_replace(' ', '', htmlspecialchars($settings['nama_perusahaan'] ?? 'rimbarent')));
?>
<!-- SEO Tabbed Link Directory (desain.md Section 3.7) -->
<section class="tvk-seo-directory no-print">
    <div class="tvk-container">
        <h2 class="tvk-seo-heading">Destinasi & Paket Sewa Alat Camping Populer di Indonesia</h2>
        <div class="tvk-seo-grid">
            <div>
                <h4>Paket Berdasarkan Kapasitas</h4>
                <ul>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Sewa Tenda Camping 2 Orang Bandung</a></li>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Paket Camping Standar 3-4 Orang</a></li>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Paket Family Glamping & Group 6 Orang</a></li>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Paket Ekspedisi Gunung 8-10 Orang</a></li>
                </ul>
            </div>
            <div>
                <h4>Destinasi Camping Favorit</h4>
                <ul>
                    <li><a href="<?= $base_path ?>index.php#destinasi-section">Camping Ranca Upas Ciwidey</a></li>
                    <li><a href="<?= $base_path ?>index.php#destinasi-section">Pendakian Gunung Papandayan Garut</a></li>
                    <li><a href="<?= $base_path ?>index.php#destinasi-section">Pine Forest Camp Lembang Bandung</a></li>
                    <li><a href="<?= $base_path ?>index.php#destinasi-section">Ekspedisi Segara Anak Gunung Rinjani</a></li>
                </ul>
            </div>
            <div>
                <h4>Perlengkapan Outdoor Terbaik</h4>
                <ul>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Tenda Dome Waterproof Double Layer</a></li>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Sleeping Bag Polar Thermal & Matras Foil</a></li>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Kompor Portable Windproof & Nesting</a></li>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Carrier 60L, Headlamp & Flysheet</a></li>
                </ul>
            </div>
            <div>
                <h4>Layanan Pelanggan</h4>
                <ul>
                    <li><a href="<?= $base_path ?>index.php#search-widget">Cek Kuota Ketersediaan Alat Real-Time</a></li>
                    <li><a href="<?= $base_path ?>user/booking.php">Booking Online Instan Tanpa Ribet</a></li>
                    <li><a href="<?= $base_path ?>user/status.php">Konfirmasi & Verifikasi Pembayaran Cepat</a></li>
                    <li><a href="#contact" onclick="event.preventDefault(); openModalById('contact-dialog');">Konsultasi Perlengkapan Pendakian Gratis</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Mega Footer (desain.md Section 3.7 - #1B242C) -->
<footer class="tvk-mega-footer no-print">
    <div class="tvk-container">
        <div class="tvk-footer-top">
            <!-- Kolom 1: Brand Wordmark Persis Header -->
            <div class="tvk-footer-col tvk-footer-brand-col">
                <a href="<?= $base_path ?>index.php" class="tvk-brand tvk-footer-brand-mark" style="margin-bottom: 12px;">
                    <span class="tvk-brand-wordmark" style="color: #FFFFFF; font-size: 26px;"><?= $brand_word ?></span>
                    <svg class="tvk-brand-bird" viewBox="0 0 28 24" width="24" height="20" fill="none" aria-hidden="true" style="color: #0194F3;">
                        <path d="M26.5 3.5C21.5 4.2 17.2 7.4 14.5 11.2C11.8 8.2 7.2 6.5 2 7.5C6.2 10.2 9.4 13.8 11.2 18.5C13.8 15.8 17.5 14.5 22.5 15C19.2 12.2 19.5 8.5 26.5 3.5Z" fill="currentColor"/>
                    </svg>
                </a>
                <p class="tvk-footer-address">
                    <?= htmlspecialchars($settings['alamat_perusahaan'] ?? 'Jl. Adventure No. 123, Bandung, Jawa Barat') ?>
                </p>
                <div class="tvk-trust-badges">
                    <span class="tvk-trust-chip">SSL Secured</span>
                    <span class="tvk-trust-chip">Alat Steril & Terawat</span>
                    <span class="tvk-trust-chip">Verifikasi Cepat</span>
                </div>
            </div>

            <!-- Kolom 2: Navigasi Produk -->
            <div class="tvk-footer-col">
                <h4>Produk & Layanan</h4>
                <ul>
                    <li><a href="<?= $base_path ?>index.php#katalog-section">Katalog Paket Camping</a></li>
                    <li><a href="<?= $base_path ?>index.php#search-widget">Cek Kuota & Jadwal</a></li>
                    <li><a href="<?= $base_path ?>index.php#promo-section">Promo & Voucher Diskon</a></li>
                    <li><a href="<?= $base_path ?>user/booking.php">Pemesanan Online</a></li>
                    <li><a href="<?= $base_path ?>user/status.php">Lacak Status Booking</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Bantuan & Dukungan -->
            <div class="tvk-footer-col">
                <h4>Dukungan & Informasi</h4>
                <ul>
                    <li><a href="<?= $base_path ?>index.php#about">Tentang <?= htmlspecialchars($settings['nama_perusahaan'] ?? 'Rimba Rent') ?></a></li>
                    <li><a href="<?= $base_path ?>index.php#aturan-section">Syarat & Peraturan Sewa</a></li>
                    <li><button type="button" class="tvk-footer-link-btn" onclick="openModalById('contact-dialog')">Kirim Pesan ke Admin</button></li>
                    <li><a href="<?= $base_path ?>user/login.php">Masuk Akun Member</a></li>
                    <li><a href="<?= $base_path ?>user/register.php">Daftar Member Baru</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Partner Pembayaran Resmi -->
            <div class="tvk-footer-col">
                <h4>Partner Pembayaran</h4>
                <p class="tvk-footer-subtext">Transaksi resmi dengan berbagai pilihan transfer bank & dompet digital:</p>
                <div class="tvk-payment-grid">
                    <span class="tvk-pay-badge" style="background:#005baa;">BCA</span>
                    <span class="tvk-pay-badge" style="background:#00529C;">BRI</span>
                    <span class="tvk-pay-badge" style="background:#FFB700; color:#03121A;">Mandiri</span>
                    <span class="tvk-pay-badge" style="background:#118EEA;">DANA</span>
                    <span class="tvk-pay-badge" style="background:#4C3494;">OVO</span>
                    <span class="tvk-pay-badge" style="background:#00875A;">QRIS</span>
                </div>
            </div>
        </div>

        <div class="tvk-footer-bottom">
            <p>Copyright © <?= date('Y') ?> <?= htmlspecialchars($settings['nama_perusahaan'] ?? 'Rimba Rent') ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Floating Contact / Bantuan Button -->
<button type="button" class="tvk-floating-help no-print" onclick="openModalById('contact-dialog')" aria-label="Bantuan dan Kirim Pesan">
    <?= tvk_icon('chat', 18) ?>
    <span class="tvk-floating-help-text">Pusat Bantuan</span>
</button>

<!-- Native Modal Dialog: Hubungi Kami / Kirim Pesan (modern-web-guidance: dialog) -->
<dialog id="contact-dialog" class="tvk-dialog no-print" closedby="any" aria-labelledby="contact-dialog-title">
    <div class="tvk-dialog-header">
        <div>
            <span class="tvk-badge-blue">Layanan Pelanggan 24/7</span>
            <h2 id="contact-dialog-title">Kirim Pesan / Tanya Ketersediaan</h2>
        </div>
        <button type="button" class="tvk-dialog-close" onclick="closeModalById('contact-dialog')" aria-label="Tutup dialog">✕</button>
    </div>
    <div class="tvk-dialog-body">
        <p class="tvk-text-secondary" style="margin-bottom: 16px;">
            Punya pertanyaan seputar kelengkapan alat, ketersediaan grup besar, atau konfirmasi pembayaran? Kirimkan pesan Anda langsung ke tim admin kami.
        </p>
        <form method="POST">
            <div class="tvk-form-group">
                <label for="nama_pengirim">Nama Lengkap</label>
                <input type="text" id="nama_pengirim" name="nama_pengirim" required autofocus
                       value="<?= htmlspecialchars($current_user_data['nama_lengkap'] ?? '') ?>"
                       placeholder="Contoh: Budi Santoso">
            </div>
            <div class="tvk-form-group">
                <label for="email_pengirim">Alamat E-mail / WhatsApp</label>
                <input type="email" id="email_pengirim" name="email_pengirim" required
                       value="<?= htmlspecialchars($current_user_data['email'] ?? '') ?>"
                       placeholder="nama@email.com">
            </div>
            <div class="tvk-form-group">
                <label for="isi_pesan">Pesan atau Pertanyaan Anda</label>
                <textarea id="isi_pesan" name="isi_pesan" rows="4" required
                          placeholder="Tulis pertanyaan Anda mengenai paket camping, jadwal sewa, atau request khusus..."></textarea>
            </div>
            <div class="tvk-dialog-actions">
                <button type="button" class="tvk-btn tvk-btn-ghost" onclick="closeModalById('contact-dialog')">Batal</button>
                <button type="submit" name="kirim_pesan_publik" class="tvk-btn tvk-btn-primary">
                    Kirim Pesan
                </button>
            </div>
        </form>
    </div>
</dialog>

<!-- Mobile Sticky Bottom Navigation (< 768px - desain.md Section 4.3) -->
<nav class="tvk-mobile-bottom-nav no-print" aria-label="Navigasi Bawah Mobile">
    <a href="<?= $base_path ?>index.php" class="tvk-mob-nav-item <?= $active_page === 'home' ? 'active' : '' ?>" <?= $active_page === 'home' ? 'aria-current="page"' : '' ?>>
        <?= tvk_icon('home', 18) ?>
        <span>Awal</span>
    </a>
    <a href="<?= $base_path ?>index.php#katalog-section" class="tvk-mob-nav-item">
        <?= tvk_icon('tent', 18) ?>
        <span>Katalog</span>
    </a>
    <a href="<?= $base_path ?>user/booking.php" class="tvk-mob-nav-item <?= $active_page === 'booking' ? 'active' : '' ?>" <?= $active_page === 'booking' ? 'aria-current="page"' : '' ?>>
        <span class="tvk-mob-cta"><?= tvk_icon('plus', 16) ?></span>
        <span>Sewa</span>
    </a>
    <a href="<?= $base_path ?>user/status.php" class="tvk-mob-nav-item <?= $active_page === 'status' ? 'active' : '' ?>" <?= $active_page === 'status' ? 'aria-current="page"' : '' ?>>
        <?= tvk_icon('ticket', 18) ?>
        <span>Pesanan</span>
    </a>
    <?php if (is_logged_in()): ?>
        <a href="<?= $base_path ?>user/status.php" class="tvk-mob-nav-item">
            <?= tvk_icon('user', 18) ?>
            <span>Akun</span>
        </a>
    <?php else: ?>
        <a href="<?= $base_path ?>user/login.php" class="tvk-mob-nav-item <?= $active_page === 'login' ? 'active' : '' ?>" <?= $active_page === 'login' ? 'aria-current="page"' : '' ?>>
            <?= tvk_icon('user', 18) ?>
            <span>Masuk</span>
        </a>
    <?php endif; ?>
</nav>

<!-- Toast Notification Container -->
<div id="tvk-toast-container" class="tvk-toast-container no-print" aria-live="polite"></div>

<script src="<?= $base_path ?>assets/js/script.js?v=6.0"></script>

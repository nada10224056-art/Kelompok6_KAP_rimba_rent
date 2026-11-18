<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (is_logged_in()) {
    redirect('../index.php');
}

$settings = get_interface_settings();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_user'])) {
    $email = escape(clean_input($_POST['email'] ?? ''));
    $password = md5($_POST['password'] ?? '');

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $user = fetch_single($query);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nama_lengkap'];
        set_flash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
        if (!empty($_SESSION['redirect_after_login'])) {
            $target = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            redirect($target);
        }
        redirect('../index.php');
    } else {
        $error = 'Email atau password yang Anda masukkan salah!';
    }
}

$base_path = '../';
$active_page = 'login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In Member — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.1">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="tvk-container tvk-section">
    <div class="tvk-info-split" style="max-width: 960px; margin-inline: auto; align-items: stretch;">
        <!-- Kiri: Keuntungan Member -->
        <div class="tvk-surface-box" style="background: linear-gradient(145deg, var(--navy-blue) 0%, var(--dark-blue) 60%, var(--primary-blue) 100%); color: #fff; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <span class="tvk-strip-badge">RIMBA PRIORITY MEMBER</span>
                <h1 style="font-size: 28px; font-weight: 800; margin-top: 14px; line-height: 1.25;">
                    Nikmati Kemudahan Sewa Alat Camping di <?= htmlspecialchars($settings['nama_perusahaan']) ?>
                </h1>
                <p style="font-size: 14px; opacity: 0.9; margin-top: 12px;">
                    Masuk ke akun Anda untuk memesan paket perlengkapan gunung, menggunakan kode voucher diskon, dan memantau status verifikasi pembayaran.
                </p>

                <div style="display: grid; gap: 12px; margin-top: 24px;">
                    <div style="background: rgba(255,255,255,0.1); padding: 14px 16px; border-radius: 10px;">
                        <strong style="font-size: 14px; display: block;">01. Voucher Diskon Member</strong>
                        <small style="opacity: 0.85;">Gunakan kode voucher promo saat melakukan pemesanan paket</small>
                    </div>
                    <div style="background: rgba(255,255,255,0.1); padding: 14px 16px; border-radius: 10px;">
                        <strong style="font-size: 14px; display: block;">02. Data Penyewa Tersimpan Otomatis</strong>
                        <small style="opacity: 0.85;">Pemesanan berikutnya lebih cepat tanpa perlu mengisi ulang identitas</small>
                    </div>
                    <div style="background: rgba(255,255,255,0.1); padding: 14px 16px; border-radius: 10px;">
                        <strong style="font-size: 14px; display: block;">03. E-Voucher Resmi & Riwayat Lengkap</strong>
                        <small style="opacity: 0.85;">Unduh atau cetak bukti booking resmi langsung dari halaman pesanan</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kanan: Form Login -->
        <div class="tvk-surface-box" style="display: flex; flex-direction: column; justify-content: center;">
            <span class="tvk-badge-blue" style="align-self: flex-start;">Akun Penyewa</span>
            <h2 style="font-size: 24px; font-weight: 800; margin-top: 8px; margin-bottom: 6px;">Log In ke Akun Anda</h2>
            <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 20px;">
                Masukkan alamat email dan password yang terdaftar.
            </p>

            <?php if ($error): ?>
                <div class="tvk-alert tvk-alert-error" style="margin-top: 0;">
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="tvk-form-group">
                    <label for="login_email">Alamat E-mail</label>
                    <input type="email" id="login_email" name="email" placeholder="contoh@email.com" required autofocus>
                </div>

                <div class="tvk-form-group">
                    <label for="login_password">Password</label>
                    <input type="password" id="login_password" name="password" placeholder="Masukkan password Anda" required>
                </div>

                <button type="submit" name="login_user" class="tvk-btn tvk-btn-orange tvk-btn-lg" style="width: 100%; margin-top: 6px;">
                    Masuk Sekarang
                </button>
            </form>

            <div style="text-align: center; margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--border-subtle); font-size: 14px;">
                Belum punya akun member? <a href="register.php" style="font-weight: 800; color: var(--primary-blue);">Daftar Gratis Sekarang</a>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (is_admin_logged_in()) {
    redirect('index.php');
}

$settings = get_interface_settings();
$brand_word = strtolower(str_replace(' ', '', htmlspecialchars($settings['nama_perusahaan'] ?? 'rimbarent')));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_admin'])) {
    $username = escape(clean_input($_POST['username'] ?? ''));
    $password = md5($_POST['password'] ?? '');

    $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $admin = fetch_single($query);

    if ($admin) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['nama_lengkap'];
        set_flash('success', 'Selamat datang di Partner Control Center, ' . $admin['nama_lengkap'] . '!');
        redirect('index.php');
    } else {
        $error = 'Username atau password Admin tidak sesuai!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Partner — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.1">
</head>
<body style="background: linear-gradient(135deg, var(--navy-blue) 0%, var(--dark-blue) 60%, var(--primary-blue) 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">

    <div class="tvk-surface-box" style="max-width: 440px; width: 100%; padding: 36px 32px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <div class="tvk-brand" style="justify-content: center; margin-bottom: 12px;">
                <span class="tvk-brand-wordmark" style="color: #0194F3; font-size: 28px;"><?= $brand_word ?></span>
                <svg class="tvk-brand-bird" viewBox="0 0 28 24" width="24" height="20" fill="none" aria-hidden="true" style="color: #0194F3;">
                    <path d="M26.5 3.5C21.5 4.2 17.2 7.4 14.5 11.2C11.8 8.2 7.2 6.5 2 7.5C6.2 10.2 9.4 13.8 11.2 18.5C13.8 15.8 17.5 14.5 22.5 15C19.2 12.2 19.5 8.5 26.5 3.5Z" fill="currentColor"/>
                </svg>
            </div>
            <span class="tvk-badge-blue" style="display: table; margin-inline: auto; margin-bottom: 8px;">PARTNER CONTROL CENTER</span>
            <h1 style="font-size: 23px; font-weight: 800;">Portal Admin <?= htmlspecialchars($settings['nama_perusahaan']) ?></h1>
            <p style="font-size: 13px; color: var(--text-secondary); margin-top: 4px;">
                Kelola katalog paket, kuota ketersediaan, dan verifikasi pesanan pelanggan.
            </p>
        </div>

        <?php if ($error): ?>
            <div class="tvk-alert tvk-alert-error" style="margin-top: 0;">
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="tvk-form-group">
                <label for="adm_user">Username Admin</label>
                <input type="text" id="adm_user" name="username" placeholder="Masukkan username admin" required autofocus>
            </div>

            <div class="tvk-form-group">
                <label for="adm_pass">Password Admin</label>
                <input type="password" id="adm_pass" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="login_admin" class="tvk-btn tvk-btn-primary tvk-btn-lg" style="width: 100%; margin-top: 8px;">
                Masuk ke Dashboard Admin
            </button>
        </form>

        <div style="text-align: center; margin-top: 22px; padding-top: 16px; border-top: 1px solid var(--border-subtle); font-size: 13px;">
            <a href="../index.php" style="color: var(--text-secondary); font-weight: 600;">← Kembali ke Halaman Utama Website</a>
        </div>
    </div>

</body>
</html>

<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (is_logged_in()) {
    redirect('../index.php');
}

$settings = get_interface_settings();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_user'])) {
    $nama_lengkap = escape(clean_input($_POST['nama_lengkap'] ?? ''));
    $tanggal_lahir = escape($_POST['tanggal_lahir'] ?? '');
    $alamat = escape(clean_input($_POST['alamat'] ?? ''));
    $jenis_kelamin = escape($_POST['jenis_kelamin'] ?? '');
    $jenis_identitas = escape($_POST['jenis_identitas'] ?? '');
    $no_identitas = escape(clean_input($_POST['no_identitas'] ?? ''));
    $no_hp = escape(clean_input($_POST['no_hp'] ?? ''));
    $email = escape(clean_input($_POST['email'] ?? ''));
    $password = md5($_POST['password'] ?? '');

    if (!validate_email($email)) {
        $error = 'Format email tidak valid!';
    } elseif (count_rows("SELECT id FROM users WHERE email = '$email'") > 0) {
        $error = 'Alamat email sudah terdaftar! Silakan login.';
    } elseif (count_rows("SELECT id FROM users WHERE no_identitas = '$no_identitas'") > 0) {
        $error = 'Nomor identitas (KTP/SIM/Paspor) sudah terdaftar!';
    } else {
        $query = "INSERT INTO users (nama_lengkap, tanggal_lahir, alamat, jenis_kelamin, jenis_identitas, no_identitas, no_hp, email, password) 
                  VALUES ('$nama_lengkap', '$tanggal_lahir', '$alamat', '$jenis_kelamin', '$jenis_identitas', '$no_identitas', '$no_hp', '$email', '$password')";
        if (query($query)) {
            $new_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $new_id;
            $_SESSION['user_name'] = $nama_lengkap;
            set_flash('success', 'Registrasi berhasil! Selamat datang di ' . $settings['nama_perusahaan'] . ', ' . $nama_lengkap . '.');
            redirect('../index.php');
        } else {
            $error = 'Terjadi kesalahan saat menyimpan pendaftaran.';
        }
    }
}

$base_path = '../';
$active_page = 'register';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member Baru — <?= htmlspecialchars($settings['nama_perusahaan']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css?v=6.0">
</head>
<body>

<?php include '../includes/header.php'; ?>

<main class="tvk-container tvk-section">
    <div class="tvk-surface-box" style="max-width: 820px; margin-inline: auto;">
        <div style="text-align: center; margin-bottom: 24px;">
            <span class="tvk-badge-blue">Pendaftaran Member Baru</span>
            <h1 style="font-size: 26px; font-weight: 800; margin-top: 8px;">Buat Akun <?= htmlspecialchars($settings['nama_perusahaan']) ?></h1>
            <p style="font-size: 14px; color: var(--text-secondary); margin-top: 4px;">
                Data diri ini akan digunakan secara otomatis untuk mempercepat verifikasi penyewaan alat camping Anda.
            </p>
        </div>

        <?php if ($error): ?>
            <div class="tvk-alert tvk-alert-error">
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                <div class="tvk-form-group">
                    <label for="reg_nama">Nama Lengkap (Sesuai KTP/SIM)</label>
                    <input type="text" id="reg_nama" name="nama_lengkap" required
                           value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>"
                           placeholder="Masukkan nama lengkap">
                </div>

                <div class="tvk-form-group">
                    <label for="reg_tgl_lahir">Tanggal Lahir</label>
                    <input type="date" id="reg_tgl_lahir" name="tanggal_lahir" required
                           value="<?= htmlspecialchars($_POST['tanggal_lahir'] ?? '') ?>">
                </div>

                <div class="tvk-form-group">
                    <label for="reg_jk">Jenis Kelamin</label>
                    <select id="reg_jk" name="jenis_kelamin" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" <?= (($_POST['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= (($_POST['jenis_kelamin'] ?? '') === 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <div class="tvk-form-group">
                    <label for="reg_hp">Nomor Handphone / WhatsApp</label>
                    <input type="tel" id="reg_hp" name="no_hp" required
                           value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                           placeholder="08xxxxxxxxxx">
                </div>

                <div class="tvk-form-group">
                    <label for="reg_jenis_id">Jenis Identitas Jaminan</label>
                    <select id="reg_jenis_id" name="jenis_identitas" required>
                        <option value="KTP" <?= (($_POST['jenis_identitas'] ?? '') === 'KTP') ? 'selected' : '' ?>>KTP (Kartu Tanda Penduduk)</option>
                        <option value="SIM" <?= (($_POST['jenis_identitas'] ?? '') === 'SIM') ? 'selected' : '' ?>>SIM (Surat Izin Mengemudi)</option>
                        <option value="Paspor" <?= (($_POST['jenis_identitas'] ?? '') === 'Paspor') ? 'selected' : '' ?>>Paspor</option>
                    </select>
                </div>

                <div class="tvk-form-group">
                    <label for="reg_no_id">Nomor Identitas (NIK / No. SIM)</label>
                    <input type="text" id="reg_no_id" name="no_identitas" required
                           value="<?= htmlspecialchars($_POST['no_identitas'] ?? '') ?>"
                           placeholder="16 digit NIK atau Nomor SIM">
                </div>
            </div>

            <div class="tvk-form-group">
                <label for="reg_alamat">Alamat Lengkap Domisili</label>
                <textarea id="reg_alamat" name="alamat" rows="2" required placeholder="Nama jalan, RT/RW, Kelurahan, Kecamatan, Kota"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                <div class="tvk-form-group">
                    <label for="reg_email">Alamat E-mail</label>
                    <input type="email" id="reg_email" name="email" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="nama@email.com">
                </div>

                <div class="tvk-form-group">
                    <label for="reg_pass">Password Akun</label>
                    <input type="password" id="reg_pass" name="password" required minlength="3"
                           placeholder="Buat password minimal 3 karakter">
                </div>
            </div>

            <button type="submit" name="register_user" class="tvk-btn tvk-btn-primary tvk-btn-lg" style="width: 100%; margin-top: 10px;">
                Daftar & Masuk Sekarang
            </button>
        </form>

        <div style="text-align: center; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border-subtle); font-size: 14px;">
            Sudah memiliki akun? <a href="login.php" style="font-weight: 800; color: var(--primary-blue);">Log In di sini</a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>

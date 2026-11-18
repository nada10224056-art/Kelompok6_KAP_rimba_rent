<?php
/**
 * Helper Functions - Rimba Rent (Traveloka-Style Design System)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Cek apakah admin sudah login
 * @return bool
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirect ke halaman tertentu
 * @param string $url - URL tujuan
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Set flash message
 * @param string $type - success, error, warning, info
 * @param string $message - Pesan yang akan ditampilkan
 */
function set_flash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

/**
 * Get flash message dan hapus dari session
 * @return array|null
 */
function get_flash() {
    if (isset($_SESSION['flash_message'])) {
        $flash = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Render clean Traveloka-style SVG vector icons (no emojis)
 */
function tvk_icon($name, $size = 20, $class = '') {
    $s = (int)$size;
    $cls = $class ? ' class="' . htmlspecialchars($class) . '"' : '';
    $attrs = 'width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"' . $cls;

    $icons = [
        'tent' => '<svg ' . $attrs . '><path d="M3.5 20 12 4l8.5 16"/><path d="M12 4v16"/><path d="M2 20h20"/><path d="m9 20 3-6 3 6"/></svg>',
        'backpack' => '<svg ' . $attrs . '><path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/><path d="M8 21v-5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v5"/><path d="M8 10h8"/></svg>',
        'compass' => '<svg ' . $attrs . '><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
        'mountain' => '<svg ' . $attrs . '><path d="m8 3 4 8 5-5 5 15H2L8 3z"/><path d="M4.14 15.08c2.62-1.57 5.24-1.43 7.86.42 2.74 1.94 5.49 2.89 8.23.19"/></svg>',
        'calendar' => '<svg ' . $attrs . '><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/></svg>',
        'search' => '<svg ' . $attrs . '><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
        'users' => '<svg ' . $attrs . '><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'user' => '<svg ' . $attrs . '><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'ticket' => '<svg ' . $attrs . '><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>',
        'percent' => '<svg ' . $attrs . '><circle cx="12" cy="12" r="10"/><line x1="15" x2="9" y1="9" y2="15"/><path d="M9 9h.01"/><path d="M15 15h.01"/></svg>',
        'copy' => '<svg ' . $attrs . '><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>',
        'info' => '<svg ' . $attrs . '><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>',
        'check-circle' => '<svg ' . $attrs . '><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>',
        'check' => '<svg ' . $attrs . '><path d="M20 6 9 17l-5-5"/></svg>',
        'shield' => '<svg ' . $attrs . '><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
        'bolt' => '<svg ' . $attrs . '><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        'card' => '<svg ' . $attrs . '><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>',
        'chat' => '<svg ' . $attrs . '><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>',
        'map-pin' => '<svg ' . $attrs . '><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
        'star' => '<svg ' . $attrs . ' fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'grid' => '<svg ' . $attrs . '><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>',
        'printer' => '<svg ' . $attrs . '><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg>',
        'upload' => '<svg ' . $attrs . '><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>',
        'trash' => '<svg ' . $attrs . '><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>',
        'settings' => '<svg ' . $attrs . '><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        'chart' => '<svg ' . $attrs . '><line x1="18" x2="18" y1="20" y2="10"/><line x1="12" x2="12" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="14"/></svg>',
        'mail' => '<svg ' . $attrs . '><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'logout' => '<svg ' . $attrs . '><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>',
        'external' => '<svg ' . $attrs . '><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>',
        'home' => '<svg ' . $attrs . '><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'plus' => '<svg ' . $attrs . '><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>',
        'chevron-down' => '<svg ' . $attrs . '><path d="m6 9 6 6 6-6"/></svg>'
    ];

    return $icons[$name] ?? $icons['info'];
}

/**
 * Display flash message HTML dengan gaya Traveloka Alert Banner
 */
function display_flash() {
    $flash = get_flash();
    if ($flash) {
        $type_class = 'tvk-alert-info';
        $icon = tvk_icon('info', 18);
        if ($flash['type'] === 'success') {
            $type_class = 'tvk-alert-success';
            $icon = tvk_icon('check-circle', 18);
        } elseif ($flash['type'] === 'error') {
            $type_class = 'tvk-alert-error';
            $icon = tvk_icon('info', 18);
        } elseif ($flash['type'] === 'warning') {
            $type_class = 'tvk-alert-warning';
            $icon = tvk_icon('info', 18);
        }

        echo "<div class='tvk-alert {$type_class}' role='status'>";
        echo "<div class='tvk-alert-content'><span class='tvk-alert-icon' aria-hidden='true'>{$icon}</span><span>" . htmlspecialchars($flash['message']) . "</span></div>";
        echo "<button type='button' class='tvk-alert-close' onclick='this.parentElement.remove()' aria-label='Tutup notifikasi'>✕</button>";
        echo "</div>";
    }
}

/**
 * Format rupiah
 * @param float $angka
 * @return string
 */
function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

/**
 * Format tanggal Indonesia
 * @param string $date
 * @return string
 */
function tanggal_indo($date) {
    if (!$date) return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $clean_date = substr($date, 0, 10);
    $split = explode('-', $clean_date);
    if (count($split) < 3) return $date;
    return (int)$split[2] . ' ' . ($bulan[(int)$split[1]] ?? '') . ' ' . $split[0];
}

/**
 * Generate kode booking unik
 * @return string
 */
function generate_kode_booking() {
    return 'SYWL-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 8));
}

/**
 * Upload file ke folder assets/images/<folder>
 * @param array $file - $_FILES['nama_field']
 * @param string $folder - Folder tujuan upload (paket, backgrounds, logos, bukti, uploads)
 * @return string|bool - Nama file jika berhasil, false jika gagal
 */
function upload_file($file, $folder = 'uploads') {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return false;
    }

    $base_dir = dirname(__DIR__) . "/assets/images/" . $folder . "/";
    if (!file_exists($base_dir)) {
        mkdir($base_dir, 0777, true);
    }

    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    if (!in_array($file_extension, $allowed_types)) {
        return false;
    }

    if ($file["size"] > 5000000) {
        return false;
    }

    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $base_dir . $new_filename;

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        // Sync juga ke folder MAMP htdocs jika berada di luar htdocs agar gambar langsung tampil
        $mamp_dir = "/Applications/MAMP/htdocs/rimba_rent/assets/images/" . $folder . "/";
        if (is_dir("/Applications/MAMP/htdocs/rimba_rent") && realpath($base_dir) !== realpath($mamp_dir)) {
            if (!file_exists($mamp_dir)) {
                @mkdir($mamp_dir, 0777, true);
            }
            @copy($target_file, $mamp_dir . $new_filename);
        }
        return $new_filename;
    }

    return false;
}

/**
 * Resolve URL gambar paket dengan pengecekan folder otomatis & fallback anti-broken
 */
function get_paket_image_url($foto_paket, $base_path = '') {
    $root_dir = dirname(__DIR__);
    if (!empty($foto_paket)) {
        if (file_exists($root_dir . "/assets/images/paket/" . $foto_paket)) {
            return $base_path . "assets/images/paket/" . $foto_paket;
        }
        if (file_exists($root_dir . "/assets/images/uploads/" . $foto_paket)) {
            return $base_path . "assets/images/uploads/" . $foto_paket;
        }
        if (file_exists($root_dir . "/assets/images/backgrounds/" . $foto_paket)) {
            return $base_path . "assets/images/backgrounds/" . $foto_paket;
        }
    }
    // Fallback ke paket-b.svg jika ada, atau data URI SVG
    if (file_exists($root_dir . "/assets/images/paket/paket-b.svg")) {
        return $base_path . "assets/images/paket/paket-b.svg";
    }
    return "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500"><rect width="800" height="500" fill="#02457A"/><polygon points="240,390 400,200 560,390" fill="#FF5E1F"/><text x="400" y="440" text-anchor="middle" fill="#ffffff" font-family="sans-serif" font-size="28" font-weight="bold">Rimba Rent Outdoor</text></svg>');
}

/**
 * Resolve URL gambar background home
 */
function get_bg_image_url($bg_file, $base_path = '') {
    $root_dir = dirname(__DIR__);
    if (!empty($bg_file)) {
        if (file_exists($root_dir . "/assets/images/backgrounds/" . $bg_file)) {
            return $base_path . "assets/images/backgrounds/" . $bg_file;
        }
        if (file_exists($root_dir . "/assets/images/uploads/" . $bg_file)) {
            return $base_path . "assets/images/uploads/" . $bg_file;
        }
    }
    return '';
}

/**
 * Resolve URL logo perusahaan
 */
function get_logo_image_url($logo_file, $base_path = '') {
    $root_dir = dirname(__DIR__);
    if (!empty($logo_file)) {
        if (file_exists($root_dir . "/assets/images/logos/" . $logo_file)) {
            return $base_path . "assets/images/logos/" . $logo_file;
        }
        if (file_exists($root_dir . "/assets/images/uploads/" . $logo_file)) {
            return $base_path . "assets/images/uploads/" . $logo_file;
        }
    }
    return '';
}

/**
 * Enrich metadata paket (Kapasitas, Kategori, Rating, Harga Coret, Fasilitas)
 */
function get_paket_metadata($paket) {
    $id = (int)($paket['id'] ?? 1);
    $desc = $paket['deskripsi'] ?? '';
    $harga = (float)($paket['harga'] ?? 150000);

    // Ekstrak kapasitas orang dari deskripsi jika ada (misal: "untuk 4 orang")
    $kapasitas_angka = 2;
    if (preg_match('/(\d+)\s*orang/i', $desc, $m)) {
        $kapasitas_angka = (int)$m[1];
    } else {
        $map_kap = [1 => 2, 2 => 3, 3 => 4, 4 => 5, 5 => 6, 6 => 7, 7 => 8, 8 => 10];
        $kapasitas_angka = $map_kap[$id] ?? 4;
    }

    // Kategori filter
    if ($kapasitas_angka <= 2) {
        $kategori = 'couple';
        $kategori_label = 'Couple Camp (2 Org)';
    } elseif ($kapasitas_angka <= 4) {
        $kategori = 'standar';
        $kategori_label = 'Small Group (3-4 Org)';
    } elseif ($kapasitas_angka <= 6) {
        $kategori = 'keluarga';
        $kategori_label = 'Family & Team (5-6 Org)';
    } else {
        $kategori = 'ekspedisi';
        $kategori_label = 'Big Expedition (7-10 Org)';
    }

    // Rating & Ulasan realistis konsisten per ID
    $ratings = [1 => '9.5', 2 => '9.3', 3 => '9.6', 4 => '9.4', 5 => '9.7', 6 => '9.5', 7 => '9.6', 8 => '9.8'];
    $reviews = [1 => 148, 2 => 112, 3 => 219, 4 => 94, 5 => 167, 6 => 76, 7 => 88, 8 => 134];
    $rating = $ratings[$id] ?? '9.4';
    $review_count = $reviews[$id] ?? 85;

    // Harga asli sebelum diskon (20% lebih tinggi)
    $harga_asli = round(($harga * 1.25) / 5000) * 5000;
    $hemat_persen = round((($harga_asli - $harga) / $harga_asli) * 100);

    // Ekstrak fasilitas dari deskripsi setelah kata "Termasuk:" atau buat daftar default
    $fasilitas = [];
    if (stripos($desc, 'Termasuk:') !== false) {
        $parts = explode('Termasuk:', $desc, 2);
        $raw_items = explode(',', rtrim(trim($parts[1]), '.'));
        foreach ($raw_items as $item) {
            $clean = trim($item);
            if ($clean !== '') {
                $fasilitas[] = $clean;
            }
        }
    }
    if (empty($fasilitas)) {
        $fasilitas = [
            "Tenda Dome Kapasitas {$kapasitas_angka}P Double Layer",
            "{$kapasitas_angka}x Sleeping Bag Polar Hangat",
            "{$kapasitas_angka}x Matras Spons Anti Lembab",
            "Kompor Portable Windproof + Gas",
            "Nesting Cooking Set Lengkap",
            "Lampu Tenda LED Emergency"
        ];
    }

    return [
        'kapasitas_angka' => $kapasitas_angka,
        'kapasitas_label' => $kapasitas_angka . ' Orang',
        'kategori' => $kategori,
        'kategori_label' => $kategori_label,
        'rating' => $rating,
        'review_count' => $review_count,
        'harga_asli' => $harga_asli,
        'hemat_persen' => $hemat_persen,
        'fasilitas' => $fasilitas
    ];
}

/**
 * Daftar Kupon Promo Onboarding (Sesuai desain.md Section 3.3)
 */
function get_promo_list() {
    return [
        [
            'kode' => 'RIMBAYUK',
            'judul' => 'Diskon Pengguna Baru Rp 25.000',
            'deskripsi' => 'Potongan langsung Rp 25.000 untuk semua paket camping (Min. transaksi Rp 120.000)',
            'tipe' => 'nominal',
            'nilai' => 25000,
            'min_transaksi' => 120000,
            'badge' => 'Pengguna Baru'
        ],
        [
            'kode' => 'CAMPSERU',
            'judul' => 'Diskon Spesial 15% Semua Paket',
            'deskripsi' => 'Hemat 15% hingga Rp 75.000 untuk sewa perlengkapan grup & keluarga',
            'tipe' => 'persen',
            'nilai' => 15,
            'max_diskon' => 75000,
            'min_transaksi' => 150000,
            'badge' => 'Paling Laris'
        ],
        [
            'kode' => 'WEEKENDHEMAT',
            'judul' => 'Ekstra Potongan Rp 50.000',
            'deskripsi' => 'Khusus penyewaan grup atau multi-hari minimal transaksi Rp 280.000',
            'tipe' => 'nominal',
            'nilai' => 50000,
            'min_transaksi' => 280000,
            'badge' => 'Promo Weekend'
        ]
    ];
}

/**
 * Hitung diskon promo berdasarkan kode & subtotal
 */
function calculate_promo_discount($kode, $subtotal) {
    $kode = strtoupper(trim((string)$kode));
    if ($kode === '') return ['valid' => false, 'diskon' => 0, 'pesan' => ''];

    foreach (get_promo_list() as $promo) {
        if ($promo['kode'] === $kode) {
            if ($subtotal < $promo['min_transaksi']) {
                return [
                    'valid' => false,
                    'diskon' => 0,
                    'pesan' => 'Minimal transaksi untuk kode ' . $kode . ' adalah ' . rupiah($promo['min_transaksi'])
                ];
            }
            $diskon = 0;
            if ($promo['tipe'] === 'nominal') {
                $diskon = $promo['nilai'];
            } elseif ($promo['tipe'] === 'persen') {
                $diskon = round($subtotal * ($promo['nilai'] / 100));
                if (isset($promo['max_diskon']) && $diskon > $promo['max_diskon']) {
                    $diskon = $promo['max_diskon'];
                }
            }
            return [
                'valid' => true,
                'kode' => $kode,
                'diskon' => $diskon,
                'pesan' => 'Voucher ' . $kode . ' berhasil dipasang! Hemat ' . rupiah($diskon)
            ];
        }
    }

    return ['valid' => false, 'diskon' => 0, 'pesan' => 'Kode voucher tidak ditemukan atau sudah kadaluarsa.'];
}

/**
 * Get interface settings
 * @return array
 */
function get_interface_settings() {
    $query = "SELECT * FROM interface_settings LIMIT 1";
    $result = fetch_single($query);

    if (!$result) {
        query("INSERT INTO interface_settings (nama_perusahaan, alamat_perusahaan, deskripsi_perusahaan, peraturan_sewa) VALUES (
            'Rimba Rent',
            'Jl. Adventure No. 123, Bandung, Jawa Barat',
            'Rimba Rent adalah platform penyewaan alat camping dan perlengkapan outdoor terlengkap dan terpercaya di Indonesia.',
            '1. Harap melakukan pembayaran sesuai dengan total yang tertera\n2. Upload bukti pembayaran setelah melakukan transfer\n3. Jaminan sewa wajib menyerahkan KTP/SIM asli yang masih berlaku saat pengambilan alat\n4. Kerusakan atau kehilangan alat menjadi tanggung jawab penyewa'
        )");
        $result = fetch_single($query);
    }

    return $result;
}

/**
 * Hitung jumlah hari antara 2 tanggal (minimal 1 hari)
 * @param string $date1
 * @param string $date2
 * @return int
 */
function hitung_hari($date1, $date2) {
    $datetime1 = new DateTime($date1);
    $datetime2 = new DateTime($date2);
    $interval = $datetime1->diff($datetime2);
    return max(1, (int)$interval->days);
}

/**
 * Clean input data
 * @param string $data
 * @return string
 */
function clean_input($data) {
    $data = trim((string)$data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validasi email
 * @param string $email
 * @return bool
 */
function validate_email($email) {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Get user data by ID
 * @param int $user_id
 * @return array|null
 */
function get_user_data($user_id) {
    $query = "SELECT * FROM users WHERE id = " . intval($user_id);
    return fetch_single($query);
}

/**
 * Get admin data by ID
 * @param int $admin_id
 * @return array|null
 */
function get_admin_data($admin_id) {
    $query = "SELECT * FROM admin WHERE id = " . intval($admin_id);
    return fetch_single($query);
}

/**
 * Cek ketersediaan kuota (mengambil dari tabel kuota atau kuota dasar harian 12 unit)
 * @param int $paket_id
 * @param string $tanggal
 * @return int - Sisa kuota
 */
function cek_kuota($paket_id, $tanggal) {
    $pid = intval($paket_id);
    $tgl = escape($tanggal);
    $query = "SELECT (kuota_total - kuota_terpakai) as sisa 
              FROM kuota 
              WHERE paket_id = $pid 
              AND tanggal_ambil = '$tgl'";
    $result = fetch_single($query);
    if ($result !== null) {
        return max(0, (int)$result['sisa']);
    }
    // Jika tanggal spesifik belum ada di tabel kuota, hitung dari default 12 dikurangi order aktif
    $active_orders = count_rows("SELECT id FROM orders WHERE paket_id = $pid AND status_pembayaran != 'Dibatalkan' AND '$tgl' BETWEEN tanggal_naik AND tanggal_turun");
    return max(0, 12 - $active_orders);
}
?>

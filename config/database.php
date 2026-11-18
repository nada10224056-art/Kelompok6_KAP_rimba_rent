<?php
/**
 * Database Configuration
 * Otomatis mendukung XAMPP / Laragon (Windows) maupun MAMP (macOS)
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS_XAMPP', '');     // Default password XAMPP / Laragon (kosong)
define('DB_PASS_MAMP', 'root');  // Default password MAMP
define('DB_NAME', 'rimba_rent');
define('DB_PORT_XAMPP', 3306);
define('DB_PORT_MAMP', 8889);
define('DB_SOCKET_MAMP', '/Applications/MAMP/tmp/mysql/mysql.sock');

mysqli_report(MYSQLI_REPORT_OFF);

$conn = false;

// 1. Jika menggunakan MAMP di macOS (Socket tersedia)
if (file_exists(DB_SOCKET_MAMP)) {
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS_MAMP, DB_NAME, DB_PORT_MAMP, DB_SOCKET_MAMP);
}

// 2. Jika menggunakan XAMPP / Laragon di Windows atau Linux (password kosong, port 3306)
if (!$conn) {
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS_XAMPP, DB_NAME, DB_PORT_XAMPP);
}
if (!$conn) {
    $conn = @mysqli_connect('127.0.0.1', DB_USER, DB_PASS_XAMPP, DB_NAME, DB_PORT_XAMPP);
}

// 3. Fallback ke TCP MAMP (password 'root', port 8889 atau 3306)
if (!$conn) {
    $conn = @mysqli_connect('127.0.0.1', DB_USER, DB_PASS_MAMP, DB_NAME, DB_PORT_MAMP);
}
if (!$conn) {
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS_MAMP, DB_NAME);
}

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: Pastikan MySQL di XAMPP/MAMP sudah dijalankan dan database 'rimba_rent' sudah dibuat. Detail: " . mysqli_connect_error());
}

// Set charset ke UTF-8
mysqli_set_charset($conn, "utf8mb4");

/**
 * Function untuk menjalankan query
 * @param string $query - SQL query
 * @return mysqli_result|bool
 */
function query($query) {
    global $conn;
    return mysqli_query($conn, $query);
}

/**
 * Function untuk escape string (mencegah SQL injection)
 * @param string $data - Data yang akan di-escape
 * @return string
 */
function escape($data) {
    global $conn;
    return mysqli_real_escape_string($conn, (string)$data);
}

/**
 * Function untuk mendapatkan single row
 * @param string $query - SQL query
 * @return array|null
 */
function fetch_single($query) {
    $result = query($query);
    if (!$result) return null;
    return mysqli_fetch_assoc($result);
}

/**
 * Function untuk mendapatkan multiple rows
 * @param string $query - SQL query
 * @return array
 */
function fetch_all($query) {
    $result = query($query);
    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}

/**
 * Function untuk mendapatkan jumlah row
 * @param string $query - SQL query
 * @return int
 */
function count_rows($query) {
    $result = query($query);
    if (!$result) return 0;
    return mysqli_num_rows($result);
}
?>

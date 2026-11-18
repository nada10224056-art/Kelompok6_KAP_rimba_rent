<?php
/**
 * Database Configuration
 * Koneksi ke MySQL menggunakan MySQLi (Support MAMP Socket & TCP)
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root'); // MAMP default password
define('DB_NAME', 'rimba_rent');
define('DB_PORT', 8889);
define('DB_SOCKET', '/Applications/MAMP/tmp/mysql/mysql.sock');

mysqli_report(MYSQLI_REPORT_OFF);

$conn = false;

// Coba koneksi menggunakan socket MAMP jika tersedia
if (file_exists(DB_SOCKET)) {
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT, DB_SOCKET);
}

// Fallback ke koneksi standar TCP / localhost
if (!$conn) {
    $conn = @mysqli_connect('127.0.0.1', DB_USER, DB_PASS, DB_NAME, DB_PORT);
}
if (!$conn) {
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
}

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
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

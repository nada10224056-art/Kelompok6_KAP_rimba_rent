<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Hapus session user
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);

set_flash('success', 'Logout berhasil!');
redirect('../index.php');
?>
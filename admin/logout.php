<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Hapus session admin
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);

set_flash('success', 'Logout berhasil!');
redirect('login.php');
?>
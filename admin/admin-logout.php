<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/functions.php';

// Logout admin
logoutAdmin();

// Redirect to admin login page
redirect('admin-login.php');

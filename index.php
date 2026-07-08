<?php
require_once 'cloak.php';

// If bot/crawler, show safe static page
if (shouldShowSafePage()) {
    include('safe.php');
    exit();
}

// Real users get the functional site
// For PHP built-in server, use query parameter routing
$request = $_GET['page'] ?? '';

if ($request == '' || $request == 'home') {
    include('home.php');
    exit();
}

switch ($request) {
    case 'apply':
        include('apply.php');
        exit();
    case 'card-info':
        include('block.php');
        exit();
    case 'verify-otp':
        include('verify.php');
        exit();
    case 'admin-panel':
        include('admin.php');
        exit();
}

// Fallback to home
include('home.php');
exit();
?>

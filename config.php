<?php
// PostgreSQL Config for Neon Database on Railway
// Reads from Railway environment variables

$host = getenv('DB_HOST') ?: getenv('PGHOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: getenv('PGDATABASE') ?: 'neondb';
$username = getenv('DB_USER') ?: getenv('PGUSER') ?: 'neondb_owner';
$password = getenv('DB_PASS') ?: getenv('PGPASSWORD') ?: '';
$port = getenv('DB_PORT') ?: getenv('PGPORT') ?: '5432';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('Service temporarily unavailable. Please try again later.');
}

// Start session
session_start();

// Admin credentials from environment or fallback
$ADMIN_USER = getenv('ADMIN_USER') ?: 'admin';
$ADMIN_PASS = getenv('ADMIN_PASS') ?: 'axis@2026';

// Helper function to sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function maskCard($num) {
    if (empty($num)) return 'N/A';
    return $num;
}
?>

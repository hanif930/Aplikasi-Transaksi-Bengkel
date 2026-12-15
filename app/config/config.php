<?php
// Konfigurasi Aplikasi & Database Bengkel
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bengkel_db');

// Auto-detect Base URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = rtrim($protocol . "://" . $host . $scriptDir, '/');

// Jika dijalankan di subfolder, pastikan link mengarah ke root public
define('BASE_URL', $baseUrl);
define('APP_NAME', 'AutoBengkel Pro');

// Helper Functions
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatDate($date) {
    if (!$date) return '-';
    return date('d/m/Y H:i', strtotime($date));
}

function formatDateOnly($date) {
    if (!$date) return '-';
    return date('d/m/Y', strtotime($date));
}

function getStatusBadge($status) {
    switch ($status) {
        case 'booked':
            return '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Menunggu Check-in</span>';
        case 'checked_in':
            return '<span class="badge bg-info text-dark"><i class="fas fa-user-check me-1"></i>Check-in (Antre)</span>';
        case 'in_progress':
            return '<span class="badge bg-primary"><i class="fas fa-tools me-1"></i>Sedang Dikerjakan</span>';
        case 'testing':
            return '<span class="badge bg-purple text-white" style="background-color:#6f42c1;"><i class="fas fa-vial me-1"></i>Pengecekan Akhir</span>';
        case 'completed':
            return '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Selesai Servis</span>';
        case 'invoiced':
            return '<span class="badge bg-secondary"><i class="fas fa-receipt me-1"></i>Selesai & Lunas</span>';
        case 'cancelled':
            return '<span class="badge bg-danger"><i class="fas fa-times me-1"></i>Dibatalkan</span>';
        default:
            return '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>';
    }
}

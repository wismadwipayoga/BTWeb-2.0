<?php
/**
 * Controller: Export to CSV (Bulk & Single)
 * Lokasi: public/export_csv.php
 */

session_start();
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/sites_detail_model.php';
require_once __DIR__ . '/../models/export_csv_model.php';

// 1. Tangkap Parameter
$ids = $_GET['ids'] ?? [];
$id_sites = $_GET['id_sites'] ?? null;
$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;

// Normalisasi ID menjadi array
if (empty($ids) && $id_sites) {
    $ids = [$id_sites];
}

if (empty($ids)) {
    die("Error: Tidak ada data site yang dipilih.");
}

// 2. Tentukan Nama File Secara Dinamis
if (count($ids) === 1) {
    // Jika cuma 1 site, ambil nama sitenya dari database (menggunakan fungsi model yang sudah ada)
    $site_info = getSiteInfo($conn, $ids[0]);
    $site_name = preg_replace('/[^a-zA-Z0-9]/', '_', $site_info['sites_name']); // Bersihkan karakter aneh
    $filename = "BTWeb_Report_" . $site_name . "_" . date('Ymd') . ".csv";
} else {
    // Jika banyak site
    $filename = "BTWeb_Bulk_Report_" . date('Ymd_His') . ".csv";
}

// 3. Ambil Data dari Model
$result = getExportData($conn, $ids, $start_date, $end_date);

// 4. Pengaturan Header HTTP
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// 4. Proses Output
$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
$separator = ";"; 

// Tulis Header
fputcsv($output, [
    'Site Name', 'Service', 'Link Status', 'Peer Name', 'POP Name', 
    'Remote Address', 'Upload (Mbps)', 'Download (Mbps)', 'Status', 'Test Date'
], $separator);

// Variabel tracker untuk grouping
$last_site_name = '';

// 5. Tulis Baris Data
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        
        $current_site_name = $row['sites_name'];
        
        // Logika Grouping: Cek apakah site masih sama dengan baris sebelumnya
        if ($current_site_name !== $last_site_name) {
            $display_site_name = $current_site_name;
            $display_service   = $row['service_internet'] ?? '-';
            $display_link_type = ($row['total_ip'] > 1) ? 'Multi Link' : 'Single Link';
            
            $last_site_name = $current_site_name; // Update tracker
        } else {
            // Kosongkan jika site sama agar tidak berulang (tampilan lebih bersih)
            $display_site_name = '';
            $display_service   = '';
            $display_link_type = '';
        }
        
        fputcsv($output, [
            $display_site_name,
            $display_service,
            $display_link_type,
            $row['peer_name'],
            $row['pop_name'],
            $row['remote_address'],
            str_replace('.', ',', $row['upload']), // Format desimal Indo
            str_replace('.', ',', $row['download']),
            $row['status'],
            $row['test_date']
        ], $separator);
    }
} else {
    fputcsv($output, ['--- Tidak ada data ditemukan ---'], $separator);
}

fclose($output);
exit;
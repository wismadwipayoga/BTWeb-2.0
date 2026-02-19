<?php
session_start();
require_once __DIR__ . '/db_conn.php';
require_once __DIR__ . '/../api/routeros_api.php';
require_once __DIR__ . '/routeros_data.php';

// Set Timezone ke GMT+7
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['SESSION'])) {
    header("Location: ../public/sites_list.php");
    exit;
}

$session = $_SESSION['SESSION'];
$api = mikrotik_connect($session['ip'], $session['user'], $session['pass']);
$user_executor = $_SESSION['user_name'] ?? 'System';

if ($api) {
    $results = routeros_data($api);
    $api->disconnect();

    if (!empty($results)) {
        $id_sites = (int)$session['id_sites'];
        
        // Ambil waktu sekarang (Waktu Nyata Server GMT+7)
        $test_date = date('Y-m-d H:i:s'); 

        $service_internet = mysqli_real_escape_string($conn, $results[0]['service_internet'] ?? '0 Mbps');
        mysqli_query($conn, "UPDATE sites SET service_internet = '$service_internet' WHERE id_sites = $id_sites");

        foreach ($results as $data) {
            $rxLast = !empty($data['receive']) ? end($data['receive']) : [];
            $txLast = !empty($data['transmit']) ? end($data['transmit']) : [];

            $rxSpeed = isset($rxLast['rx-current']) ? round($rxLast['rx-current'] / 1000000, 2) : 0;
            $txSpeed = isset($txLast['tx-current']) ? round($txLast['tx-current'] / 1000000, 2) : 0;

            $peer_name = mysqli_real_escape_string($conn, $data['peer_name']);
            $pop_name  = mysqli_real_escape_string($conn, $data['pop_name']);
            $remote    = mysqli_real_escape_string($conn, $data['remote_address']);
            $status    = mysqli_real_escape_string($conn, $data['status']);
            $executed_by    = mysqli_real_escape_string($conn, $user_executor);

            // Gunakan $current_real_time alih-alih $data['start_time'] dari router
            $sql = "INSERT INTO sites_detail (id_sites, peer_name, pop_name, remote_address, download, upload, status, test_date, executed_by) 
                    VALUES ($id_sites, '$peer_name', '$pop_name', '$remote', $rxSpeed, $txSpeed, '$status', '$test_date', '$executed_by')";
            
            mysqli_query($conn, $sql);
        }
        header("Location: ../public/sites_detail.php?id_sites=$id_sites&msg=" . urlencode("Bandwidth test berhasil! Data terbaru telah disimpan."));
    } else {
        // Jika data kosong (mungkin BGP down semua)
        header("Location: ../public/sites_detail.php?id_sites=" . $session['id_sites'] . "&error=" . urlencode("Gagal mengambil data BGP. Pastikan router merespon."));
        exit;
    }

} else {
    // Redirect dengan pesan Error jika koneksi API gagal
    header("Location: ../public/sites_detail.php?id_sites=" . $session['id_sites'] . "&error=" . urlencode("Koneksi API Gagal saat mencoba sinkronisasi data."));
    exit;
}
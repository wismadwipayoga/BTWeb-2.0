<?php
set_time_limit(0);
// Sinkronisasi Waktu
date_default_timezone_set('Asia/Jakarta'); 

require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../api/routeros_api.php';
require_once __DIR__ . '/../config/routeros_data.php';

$today_date   = date('Y-m-d');
$now_datetime = date('d M Y, H:i');
$executed_by = 'System';

echo "<h2>Bandwidth Test Automation (Smart Interval)</h2>";
echo "Waktu Sekarang: <b>$now_datetime WIB</b><br><hr>";

/**
 * 2. QUERY UTAMA (LOGIKA BARU):
 * - Mengambil Site yang belum pernah ditest (Site Baru)
 * - ATAU Site yang tes terakhirnya sudah >= 1 bulan yang lalu.
 * - DAN Site tersebut belum sukses ditest hari ini.
 */
$sql_queue = "SELECT s.id_sites, s.sites_name, s.username, s.password, last_logs.last_test
              FROM sites s
              LEFT JOIN (
                  SELECT id_sites, MAX(test_date) as last_test 
                  FROM sites_detail 
                  GROUP BY id_sites
              ) AS last_logs ON s.id_sites = last_logs.id_sites
              WHERE (
                  last_logs.last_test IS NULL 
                  OR last_logs.last_test <= DATE_SUB(NOW(), INTERVAL 1 MONTH)
              )
              AND s.id_sites NOT IN (
                  -- Jangan ambil jika hari ini sudah ada record test-nya
                  SELECT DISTINCT id_sites 
                  FROM sites_detail 
                  WHERE DATE(test_date) = '$today_date'
              )
              ORDER BY last_logs.last_test ASC 
              LIMIT 1";

$res_queue = mysqli_query($conn, $sql_queue);

if (mysqli_num_rows($res_queue) > 0) {
    $site = mysqli_fetch_assoc($res_queue);
    $id_sites = $site['id_sites'];
    $name = $site['sites_name'];
    $last_test_info = ($site['last_test']) ? $site['last_test'] : "Belum pernah";
    
    echo "Memproses: <b>$name</b><br>";
    echo "Tes Terakhir: <i>$last_test_info</i><br>";

    $ip_query = mysqli_query($conn, "SELECT ip_address FROM ip_sites WHERE id_sites = '$id_sites'");
    
    $connected = false;
    while ($row_ip = mysqli_fetch_assoc($ip_query)) {
        $ip = $row_ip['ip_address'];
        $api = new RouterosAPI();
        
        echo "Mencoba IP: $ip... ";

        if ($api->connect($ip, $site['username'], $site['password'])) {
            echo "<span style='color:green;'>Connected!</span><br>";
            
            $results = routeros_data($api); 
            $api->disconnect();

            if (!empty($results)) {
                $exec_time = date('Y-m-d H:i:s');

                // Update Service Internet Utama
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

                    $sql_insert = "INSERT INTO sites_detail (id_sites, peer_name, pop_name, remote_address, download, upload, status, test_date, executed_by) 
                                   VALUES ($id_sites, '$peer_name', '$pop_name', '$remote', $rxSpeed, $txSpeed, '$status', '$exec_time', '$executed_by')";
                    
                    mysqli_query($conn, $sql_insert);
                }
                echo "<span style='color:blue;'>Sukses: Data diarsipkan.</span><br>";
            } else {
                echo "<span style='color:orange;'>Koneksi OK, Data Btest Kosong.</span><br>";
                // Penanda sistem agar tidak looping di menit berikutnya
                mysqli_query($conn, "INSERT INTO sites_detail (id_sites, peer_name, status, test_date) VALUES ($id_sites, 'SYSTEM', 'NO_DATA', NOW())");
            }
            
            $connected = true;
            break; 
        } else {
            echo "<span style='color:red;'>Gagal.</span><br>";
        }
    }

    if (!$connected) {
        echo "<hr><b style='color:red;'>Semua IP Offline. Akan dicoba lagi pada jadwal cron berikutnya.</b><br>";
    }

} else {
    echo "<div style='padding:15px; background:#e3f2fd; border-left:5px solid #2196f3; color: #0d47a1;'>";
    echo "<b>Antrean Bersih:</b> Semua site sudah ditest dalam 1 bulan terakhir.";
    echo "</div>";
}

echo "<hr>Eksekusi selesai.";
?>
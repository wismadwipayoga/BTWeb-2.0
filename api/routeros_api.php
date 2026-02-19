<?php
require_once __DIR__.'/../libs/routeros/routeros_api.class.php';

// Tambahkan parameter agar fungsi ini fleksibel
function mikrotik_connect($ip, $user, $pass){
    $api = new RouterosAPI();
    // Timeout dipersingkat (misal 2 detik) agar proses failover ke IP selanjutnya cepat
    $api->timeout = 2; 

    if (!$api->connect($ip, $user, $pass)) {
        return false;
    }
    return $api;
}
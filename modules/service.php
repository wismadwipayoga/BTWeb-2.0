<?php
require_once __DIR__.'/../api/routeros_api.php';

function get_service($api) {
    if (!$api) return "0 Mbps";

    // 1. Ambil semua simple queue
    $api->write('/queue/simple/print');
    $res = $api->read();

    if (!empty($res)) {
        foreach ($res as $q) {
            // 2. Gunakan strtolower agar tidak masalah dengan huruf besar/kecil
            // Kita cari queue yang mengandung kata 'service' dan 'internet'
            if (strpos(strtolower($q['name']), 'service') !== false && 
                strpos(strtolower($q['name']), 'internet') !== false) {
                
                if (isset($q['max-limit'])) {
                    $limits = explode('/', $q['max-limit']);
                    // Index 1 biasanya adalah Download di MikroTik Simple Queue
                    $down = round($limits[1] / 1000000, 0); 
                    return $down . " Mbps";
                }
            }
        }
    }

    // Jika tidak ketemu yang namanya mengandung service internet, 
    // kita kembalikan 0 agar perhitungan progress bar tidak rusak
    return "0 Mbps"; 
}
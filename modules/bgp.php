<?php

require_once __DIR__.'/../api/routeros_api.php';

function get_bgp($api) {
    if (!$api) return [];

    // 1. Coba cara v7 dahulu (Session)
    // Parameter kedua dihilangkan agar default-nya TRUE (perintah selesai)
    $api->write('/routing/bgp/session/print'); 
    $res = $api->read();

    // 2. Jika v7 gagal (trap), baru coba cara v6 (Peer)
    if (isset($res['!trap']) || empty($res)) {
        $api->write('/routing/bgp/peer/print');
        $res = $api->read();
    }

    return $res;
}
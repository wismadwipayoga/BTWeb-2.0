<?php
function get_neighbor($api) {
    $api->write('/ip/neighbor/print');
    $neighbors = $api->read();
    $neighbor = [];
    foreach ($neighbors as $nb) {
        $ip = $nb['address'] ?? null;
        if ($ip) {
            $neighbor[$ip] = $nb['identity'] ?? 'Unknown POP';
        }
    }
    return $neighbor;
}
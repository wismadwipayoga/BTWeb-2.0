<?php
require_once __DIR__.'/../api/routeros_api.php';
require_once __DIR__.'/../modules/bgp.php';
require_once __DIR__.'/../modules/time.php';
require_once __DIR__.'/../modules/service.php';
require_once __DIR__.'/../modules/neighbor.php';
require_once __DIR__.'/../modules/bgp_status.php';
require_once __DIR__.'/../modules/bandwidth_test.php';

function routeros_data($api) {
    if (!$api) return [];

    $service_internet = get_service($api);
    $neighbor = get_neighbor($api);
    $bgp_peers = get_bgp($api);
    $results = [];

    foreach ($bgp_peers as $peer) {
        $remote_address = $peer['remote.address'] ?? $peer['remote-address'] ?? null;
        if (!$remote_address) continue;

        $is_established = get_bgp_status($peer);
        $startTime = get_time($api);

        $peer_name_full = $peer['name'] ?? ($peer['remote-id'] ?? 'Unknown');
        if (isset($neighbor[$remote_address])) {
            $pop_name = $neighbor[$remote_address];
        } else {
            // Jika tidak ada di neighbor, ambil dari peer_name
            // Menghapus "peer." jika ada (case-insensitive)
            $pop_name = str_ireplace('peer.', '', $peer_name_full);
        }
        
        $test_data = ['rx' => [], 'tx' => []];
        $endTime = $startTime;

        if ($is_established) {
            $test_results = get_bandwidth_test($api, $remote_address);
            $test_data['rx'] = $test_results['rx'];
            $test_data['tx'] = $test_results['tx'];
            $endTime = get_time($api);
            sleep(1);
        }

        $results[] = [
            'peer_name' => $peer_name_full,
            'pop_name' => $pop_name,
            'remote_address' => $remote_address,
            'service_internet' => $service_internet,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'receive' => $test_data['rx'],
            'transmit' => $test_data['tx'],
            'status' => $is_established ? 'Established' : 'Down'
        ];
    }

    return $results;
}
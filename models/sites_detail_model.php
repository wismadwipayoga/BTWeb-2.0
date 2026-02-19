<?php
function getSiteInfo($conn, $id_sites) {
    $id_sites = (int)$id_sites;
    $q = mysqli_query($conn, "SELECT sites_name, service_internet FROM sites WHERE id_sites = $id_sites");
    return mysqli_fetch_assoc($q);
}

function getTotalPeers($conn, $id_sites) {
    $id_sites = (int)$id_sites;
    $q = mysqli_query($conn, "SELECT COUNT(DISTINCT remote_address) as total FROM sites_detail WHERE id_sites = $id_sites");
    $data = mysqli_fetch_assoc($q);
    return $data['total'] ?? 0;
}

function getLatestResults($conn, $id_sites) {
    $id_sites = (int)$id_sites;
    return mysqli_query($conn, "
        SELECT * FROM sites_detail 
        WHERE id_sites = $id_sites 
        AND id_detail IN (
            SELECT MAX(id_detail) FROM sites_detail GROUP BY remote_address
        )
        ORDER BY peer_name ASC
    ");
}

function getFullHistory($conn, $id_sites) {
    $id_sites = (int)$id_sites;
    return mysqli_query($conn, "SELECT * FROM sites_detail WHERE id_sites = $id_sites ORDER BY test_date DESC");
}
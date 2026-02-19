<?php

/**
 * Mengambil data gabungan untuk export CSV dengan penentuan status Multi/Single Link berdasarkan Total IP
 */
function getExportData($conn, $ids, $start_date = null, $end_date = null) {
    $clean_ids = array_map('intval', $ids);
    $id_list = implode(',', $clean_ids);

    // Query dengan penambahan COUNT IP untuk menentukan status link
    $sql = "SELECT 
                s.sites_name, 
                s.service_internet,
                (SELECT COUNT(DISTINCT id_address) FROM ip_sites WHERE id_sites = s.id_sites) as total_ip,
                d.peer_name, 
                d.pop_name, 
                d.remote_address, 
                d.upload, 
                d.download, 
                d.status, 
                d.test_date 
            FROM sites_detail d
            JOIN sites s ON d.id_sites = s.id_sites
            WHERE d.id_sites IN ($id_list)";

    if (!empty($start_date) && !empty($end_date)) {
        $start = mysqli_real_escape_string($conn, $start_date);
        $end = mysqli_real_escape_string($conn, $end_date);
        $sql .= " AND DATE(d.test_date) BETWEEN '$start' AND '$end'";
    }

    $sql .= " ORDER BY s.sites_name ASC, d.test_date DESC";
    
    return mysqli_query($conn, $sql);
}
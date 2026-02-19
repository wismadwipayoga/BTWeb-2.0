<?php
// src/Models/SiteModel.php

function fetchSitesList($conn, $search = null) {
    $where_clause = "";
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $where_clause = " WHERE s.sites_name LIKE '%$search%'";
    }

    $sql = "SELECT s.*, 
                   COUNT(DISTINCT i.id_address) as total_ip, 
                   MIN(i.ip_address) as main_ip,
                   (SELECT MAX(test_date) FROM sites_detail WHERE id_sites = s.id_sites) as last_site_test,
                   (SELECT status FROM sites_detail WHERE id_sites = s.id_sites ORDER BY test_date DESC LIMIT 1) as last_status
            FROM sites s 
            LEFT JOIN ip_sites i ON s.id_sites = i.id_sites 
            $where_clause 
            GROUP BY s.id_sites 
            ORDER BY s.id_sites DESC";

    return mysqli_query($conn, $sql);
}
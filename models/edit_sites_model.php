<?php
// model/edit_sites_model.php

function getSiteById($conn, $id_sites) {
    $id_sites = (int)$id_sites;
    $stmt = $conn->prepare("SELECT * FROM sites WHERE id_sites = ?");
    $stmt->bind_param("i", $id_sites);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getSiteIps($conn, $id_sites) {
    $id_sites = (int)$id_sites;
    $stmt = $conn->prepare("SELECT * FROM ip_sites WHERE id_sites = ? ORDER BY priority ASC");
    $stmt->bind_param("i", $id_sites);
    $stmt->execute();
    return $stmt->get_result();
}

function updateSiteData($conn, $id_sites, $sites_name, $ip_addresses, $username, $site_pass) {
    // 1. Validasi format IP
    foreach ($ip_addresses as $ip) {
        $ip = trim($ip);
        if (!empty($ip) && !filter_var($ip, FILTER_VALIDATE_IP)) {
            return "Format IP Address '$ip' tidak valid!";
        }
    }

    // 2. Update info utama
    $stmt = $conn->prepare("UPDATE sites SET sites_name=?, username=?, password=? WHERE id_sites=?");
    $stmt->bind_param("sssi", $sites_name, $username, $site_pass, $id_sites);
    
    if ($stmt->execute()) {
        // 3. Hapus IP lama
        $del_stmt = $conn->prepare("DELETE FROM ip_sites WHERE id_sites=?");
        $del_stmt->bind_param("i", $id_sites);
        $del_stmt->execute();

        // 4. Masukkan kembali IP baru
        $ins_stmt = $conn->prepare("INSERT INTO ip_sites (id_sites, ip_address, priority) VALUES (?, ?, ?)");
        foreach ($ip_addresses as $index => $ip) {
            $ip = trim($ip);
            if (!empty($ip)) {
                $priority = $index + 1;
                $ins_stmt->bind_param("isi", $id_sites, $ip, $priority);
                $ins_stmt->execute();
            }
        }
        return "success";
    }
    return "Terjadi kesalahan saat memperbarui database.";
}
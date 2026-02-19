<?php

function insertSite($conn, $sites_name, $ip_addresses, $username, $site_pass) {
    // 1. Validasi awal: Cek apakah ada IP yang formatnya salah
    foreach ($ip_addresses as $ip) {
        $ip = trim($ip);
        if (!empty($ip) && !filter_var($ip, FILTER_VALIDATE_IP)) {
            return "Format IP Address '$ip' tidak valid!";
        }
    }

    // 2. Simpan ke tabel sites menggunakan Prepared Statement
    $stmt = $conn->prepare("INSERT INTO sites (sites_name, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $sites_name, $username, $site_pass);
    
    if ($stmt->execute()) {
        $id_site_baru = $stmt->insert_id;

        // 3. Simpan semua IP ke tabel ip_sites
        $stmt_ip = $conn->prepare("INSERT INTO ip_sites (id_sites, ip_address, priority) VALUES (?, ?, ?)");
        foreach ($ip_addresses as $index => $ip) {
            $ip = trim($ip);
            if (!empty($ip)) {
                $priority = $index + 1;
                $stmt_ip->bind_param("isi", $id_site_baru, $ip, $priority);
                $stmt_ip->execute();
            }
        }
        return "success";
    }
    return "Terjadi kesalahan saat menyimpan data ke database.";
}
<?php

require_once __DIR__.'/../api/routeros_api.php';

function get_identity($api) { // Tambahkan parameter $api
    if (!$api) return [];

    $api->write('/system/identity/print');
    return $api->read();
}

<?php

require_once __DIR__.'/../api/routeros_api.php';

function get_resource($api) { // Tambahkan parameter $api
    if (!$api) return [];

    $api->write('/system/resource/print');
    return $api->read();
}

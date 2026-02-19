<?php

require_once __DIR__.'/../api/routeros_api.php';

function get_time($api){

    if(!$api){
        return null;
    }

    // Ambil jam router
    $api->write('/system/clock/print');
    $data = $api->read();

    if(isset($data[0]['date']) && isset($data[0]['time'])){
        return $data[0]['date'] . ' ' . $data[0]['time'];
    }

    return null;
}
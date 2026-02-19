<?php
function bandwidth_test($api, $direction, $remote_address) {
    $api->write('/tool/bandwidth-test', false);
    $api->write('=address=' . $remote_address, false);
    $api->write('=protocol=tcp', false);
    $api->write('=direction=' . $direction, false);
    $api->write('=duration=5s', false);
    $api->write('=user=', false);
    $api->write('=password=', true);
    return $api->read(true);
}

function get_bandwidth_test($api, $remote_address) {
    $data['rx'] = bandwidth_test($api, 'receive', $remote_address);
    sleep(5); 
    $data['tx'] = bandwidth_test($api, 'transmit', $remote_address);
    return $data;
}
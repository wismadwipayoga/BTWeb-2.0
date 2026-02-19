<?php
function get_bgp_status($peer) {
    if (isset($peer['established']) && ($peer['established'] == 'true' || $peer['established'] === true)) {
        return true;
    }
    if (isset($peer['state']) && $peer['state'] == 'established') {
        return true;
    }
    return false;
}
<?php

function writeLog($event, $message)
{
    $logfile = "/var/log/cybershop.log";

    $date = date("Y-m-d H:i:s");
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';

    $log = "[$date] EVENT=$event IP=$ip MESSAGE=$message\n";

    file_put_contents($logfile, $log, FILE_APPEND);
}

?>

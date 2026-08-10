<?php

function writeLog($event,$details="")
{
    $log="/var/log/cybershop.log";

    $time=date("Y-m-d H:i:s");

    $ip=$_SERVER['REMOTE_ADDR'] ?? "UNKNOWN";

    $entry="[$time] EVENT=$event IP=$ip DETAILS=$details".PHP_EOL;

    file_put_contents($log,$entry,FILE_APPEND);
}

?>

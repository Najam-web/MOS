<?php
$host = 'smtp.gmail.com';
// $port = 465;  // Try 587 if this fails
$port = 587;  // Try 587 if this fails

$connection = fsockopen($host, $port, $errno, $errstr, 10);
if (!$connection) {
    echo "Could not connect to SMTP host: $errstr ($errno)";
} else {
    echo "Connected successfully to $host on port $port";
    fclose($connection);
}
?>
<?php

echo 'hello';


error_reporting(E_ALL); // Show all errors test
ini_set('display_errors', 1); // Display errors on the page

$connection = mysqli_connect('localhost', 'mos', 'vn[WUqZw%UV#', 'mos');

if (!$connection) {
    die('Database connection failed: ' . mysqli_connect_error());
} else {
    echo 'Database connection successful!';
}
?>
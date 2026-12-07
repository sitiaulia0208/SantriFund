<?php

$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "santri_fund";

$conn = new mysqli($serverName, $userName, $password, $dbName);

if ($conn->connect_error){
    die("Koneksi gagal:" . $conn->connect_error);
}

?>
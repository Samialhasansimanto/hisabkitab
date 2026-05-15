<?php
$host = "localhost:3307";
$user = "root";
$pass = ""; 
$dbname = "smart_finance_pro";

$conn = new mysqli($host, $user, $pass, $dbname, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
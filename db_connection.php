<?php
$host = 'localhost';  // or your online host like sql108.ezyro.com
$username = 'root';   // your DB username
$password = '';       // your DB password
$dbname = 'crm_contacts';  // your DB name

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>

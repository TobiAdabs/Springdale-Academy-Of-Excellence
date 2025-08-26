<?php
$server = "localhost";
$userdb = "root";
$pass = "";
$dbname = "student subjects";

$conn = new mysqli($server, $userdb, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed:   " . $conn->connect_error);
}
?>
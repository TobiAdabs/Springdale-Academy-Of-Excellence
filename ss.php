<?php
$server = "localhost";
$userdb2 = "root";
$pass = "";
$dbname = "student scores";

$conn2 = new mysqli($server, $userdb2, $pass, $dbname);

if ($conn2->connect_error) {
    die("Connection failed:   " . $conn->connect_error);
}
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecosystem_db";
$port = 3306; // important!

$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?> 
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "study_sessions";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// return it if including
return $conn;
?>
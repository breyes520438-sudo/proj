<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "sql208.infinityfree.com";
$user = "if0_39240201";
$pass = "8HppcrJL5YsOG";
$dbname = "if0_39240201_study_sessions";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "✅ Connected successfully!";
?>

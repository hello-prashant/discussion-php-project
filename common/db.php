<?php 
$host = "localhost";
$username = "root";
$password = "";   // <-- empty string for XAMPP
$database = "discuss";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Not connected with DB: " . $conn->connect_error);
}
?>

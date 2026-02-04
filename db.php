<?php
$host = "localhost"; // Your database host (default: localhost)
$username = "root"; // Database username
$password = ""; // Database password

// Connection to users database
$users_db = "agribaazarreg"; 
$conn_users = new mysqli($host, $username, $password, $users_db);

// Connection to agribazaar database
$agribazaar_db = "agribaazar"; 
$conn_agribazaar = new mysqli($host, $username, $password, $agribazaar_db);

// Check connections
if ($conn_users->connect_error) {
    die("Users Database Connection Failed: " . $conn_users->connect_error);
}
if ($conn_agribazaar->connect_error) {
    die("AgriBazaar Database Connection Failed: " . $conn_agribazaar->connect_error);
}
?>

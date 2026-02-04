<?php
include "db.php"; // Ensure this file exists in the same directory

if ($conn_users->connect_error) {
    die("Database Connection Failed: " . $conn_users->connect_error);
} else {
    echo "✅ Database Connected Successfully!";
}
?>

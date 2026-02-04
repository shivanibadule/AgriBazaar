<?php
session_start();
include 'db.php'; // Ensure this file correctly connects to the database

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id']; // Get the logged-in user ID
    $vegetable = $_POST['vegetable'];
    $dealer = $_POST['farmer'];  
    $quantity = floatval($_POST['quantity']); 
    $pricePerKg = floatval($_POST['cost']); 
    $totalPrice = $quantity * 100 * $pricePerKg;  
    $contactNumber = $_POST['contact'];

    // Use the correct database connection for orders
    $stmt = $conn_agribazaar->prepare("INSERT INTO orders (user_id, vegetable, dealer, quantity, price_per_kg, total_price, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issddds", $user_id, $vegetable, $dealer, $quantity, $pricePerKg, $totalPrice, $contactNumber);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Order placed successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
    }

    $stmt->close();
    $conn_agribazaar->close(); // Close the correct connection
}
?>

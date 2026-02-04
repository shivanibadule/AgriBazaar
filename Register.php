<?php
include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (!$first_name || !$last_name || !$email || !$phone || !$location || !$gender || !$password) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Check if email or phone already exists
    $check_stmt = $conn_users->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
    if (!$check_stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn_users->error]);
        exit;
    }
    $check_stmt->bind_param("ss", $email, $phone);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email or phone already exists."]);
        exit;
    }
    $check_stmt->close();

    // Insert user into database
    $stmt = $conn_users->prepare("INSERT INTO users (first_name, last_name, email, phone, location, gender, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn_users->error]);
        exit;
    }
    $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $location, $gender, $password_hash);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Registration successful! Redirecting..."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed: " . $stmt->error]);
    }
    $stmt->close();
}
$conn_users->close();
?>

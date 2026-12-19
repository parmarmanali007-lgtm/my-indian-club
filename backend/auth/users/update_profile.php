<?php
session_start();

include "../../config/database.php";

header("Content-Type: application/json");

// Check login
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Please login first."]);
    exit;
}

// Allow POST only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "POST method required."]);
    exit;
}

$user_id = $_SESSION["user_id"];

$name = trim($_POST["name"] ?? "");
$bio = trim($_POST["bio"] ?? "");

if ($name === "") {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Name is required."]);
    exit;
}

// Update profile
$stmt = mysqli_prepare(
    $conn,
    "UPDATE users SET name = ?, bio = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "ssi", $name, $bio, $user_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Profile updated successfully."
    ]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Profile update failed."]);
}

mysqli_stmt_close($stmt);
?>

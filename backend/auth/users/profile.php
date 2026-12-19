<?php
session_start();
include __DIR__ . "/../../../config/database.php";
// Check user login
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo "Please login first.";
    exit;
}

$user_id = $_SESSION["user_id"];

// Get user profile
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, username, email, profile_image, bio, created_at
     FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {
    header("Content-Type: application/json");
    echo json_encode([
        "status" => "success",
        "profile" => $user
    ]);
} else {
    http_response_code(404);
    echo "User not found.";
}

mysqli_stmt_close($stmt);
?>

<?php
session_start();

include "../../config/database.php";

header("Content-Type: application/json");

// Check login
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "Please login first."
    ]);
    exit;
}

// Allow POST only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "POST method required."
    ]);
    exit;
}

$user_id = $_SESSION["user_id"];

// Require password confirmation
$password = $_POST["password"] ?? "";

$stmt = mysqli_prepare(
    $conn,
    "SELECT password FROM users WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user || !password_verify($password, $user["password"])) {
    http_response_code(403);
    echo json_encode([
        "status" => "error",
        "message" => "Incorrect password."
    ]);
    exit;
}

// Delete account
$delete = mysqli_prepare(
    $conn,
    "DELETE FROM users WHERE id = ?"
);
mysqli_stmt_bind_param($delete, "i", $user_id);

if (mysqli_stmt_execute($delete)) {
    $_SESSION = [];
    session_destroy();

    echo json_encode([
        "status" => "success",
        "message" => "Account deleted successfully."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Account deletion failed."
    ]);
}

mysqli_stmt_close($delete);
?>

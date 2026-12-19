<?php
session_start();

include "../../config/database.php";

header("Content-Type: application/json");

// Check admin access
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    http_response_code(403);
    echo json_encode([
        "status" => "error",
        "message" => "Admin access only."
    ]);
    exit;
}

// Fetch all users
$query = "
    SELECT id, name, username, email, role, created_at
    FROM users
    ORDER BY created_at DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to fetch users."
    ]);
    exit;
}

$users = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode([
    "status" => "success",
    "total_users" => count($users),
    "users" => $users
]);
?>

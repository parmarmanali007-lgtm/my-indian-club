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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "POST method required."
    ]);
    exit;
}

$user_id = $_SESSION["user_id"];
$post_id = filter_input(INPUT_POST, "post_id", FILTER_VALIDATE_INT);

if (!$post_id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Valid Post ID required."
    ]);
    exit;
}

// Add like
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO likes (user_id, post_id) VALUES (?, ?)"
);

mysqli_stmt_bind_param($stmt, "ii", $user_id, $post_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Post liked successfully."
    ]);
} else {
    if (mysqli_stmt_errno($stmt) == 1062) {
        echo json_encode([
            "status" => "error",
            "message" => "You already liked this post."
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Unable to like post."
        ]);
    }
}

mysqli_stmt_close($stmt);
?>

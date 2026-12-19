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
$post_id = filter_input(INPUT_POST, "post_id", FILTER_VALIDATE_INT);

if (!$post_id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Valid Post ID is required."
    ]);
    exit;
}

// Delete only the logged-in user's post
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM posts WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "Post deleted successfully."
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Post not found or you are not the owner."
        ]);
    }
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Post deletion failed."
    ]);
}

mysqli_stmt_close($stmt);
?>

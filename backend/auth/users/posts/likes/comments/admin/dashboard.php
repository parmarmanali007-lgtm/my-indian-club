<?php
session_start();

include "../../config/database.php";

header("Content-Type: application/json");

// Check admin login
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

// Count total users
$user_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$total_users = mysqli_fetch_assoc($user_result)["total"];

// Count total posts
$post_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM posts");
$total_posts = mysqli_fetch_assoc($post_result)["total"];

// Count total comments
$comment_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM comments");
$total_comments = mysqli_fetch_assoc($comment_result)["total"];

// Return dashboard data
echo json_encode([
    "status" => "success",
    "dashboard" => [
        "total_users" => $total_users,
        "total_posts" => $total_posts,
        "total_comments" => $total_comments
    ]
]);
?>

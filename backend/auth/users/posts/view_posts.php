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

// Get all posts with user details
$sql = "SELECT 
            posts.id,
            posts.user_id,
            posts.content,
            posts.image,
            posts.created_at,
            users.name,
            users.username,
            users.profile_image
        FROM posts
        INNER JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC";

$result = mysqli_query($conn, $sql);

if ($result) {
    $posts = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $posts[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "posts" => $posts
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to fetch posts."
    ]);
}
?>

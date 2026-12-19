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

// Fetch all posts
$query = "
    SELECT
        posts.id,
        posts.user_id,
        posts.content,
        posts.image,
        posts.created_at,
        users.name,
        users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to fetch posts."
    ]);
    exit;
}

$posts = [];

while ($row = mysqli_fetch_assoc($result)) {
    $posts[] = $row;
}

echo json_encode([
    "status" => "success",
    "total_posts" => count($posts),
    "posts" => $posts
]);
?>
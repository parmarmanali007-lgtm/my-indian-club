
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

// Get Post ID
$post_id = filter_input(INPUT_GET, "post_id", FILTER_VALIDATE_INT);

if (!$post_id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Valid Post ID required."
    ]);
    exit;
}

// Fetch comments
$stmt = mysqli_prepare(
    $conn,
    "SELECT
        comments.id,
        comments.comment,
        comments.created_at,
        users.name,
        users.username
     FROM comments
     JOIN users ON comments.user_id = users.id
     WHERE comments.post_id = ?
     ORDER BY comments.created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$comments = [];

while ($row = mysqli_fetch_assoc($result)) {
    $comments[] = $row;
}

echo json_encode([
    "status" => "success",
    "comments" => $comments
]);

mysqli_stmt_close($stmt);
?>

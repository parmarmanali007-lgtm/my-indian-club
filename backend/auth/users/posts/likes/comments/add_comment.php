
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

// Check POST method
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
$comment = trim($_POST["comment"] ?? "");

// Validate input
if (!$post_id || $comment === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Post ID and comment are required."
    ]);
    exit;
}

// Insert comment
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO comments (user_id, post_id, comment)
     VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "iis",
    $user_id,
    $post_id,
    $comment
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Comment added successfully.",
        "comment_id" => mysqli_insert_id($conn)
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to add comment."
    ]);
}

mysqli_stmt_close($stmt);
?>

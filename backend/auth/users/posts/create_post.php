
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

// Allow POST method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "POST method required."
    ]);
    exit;
}

$user_id = $_SESSION["user_id"];
$content = trim($_POST["content"] ?? "");

if ($content === "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Post content is required."
    ]);
    exit;
}

// Insert post
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO posts (user_id, content) VALUES (?, ?)"
);

mysqli_stmt_bind_param($stmt, "is", $user_id, $content);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Post created successfully.",
        "post_id" => mysqli_insert_id($conn)
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Post creation failed."
    ]);
}

mysqli_stmt_close($stmt);
?>

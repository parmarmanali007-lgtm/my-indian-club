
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
$comment_id = filter_input(INPUT_POST, "comment_id", FILTER_VALIDATE_INT);

if (!$comment_id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Valid Comment ID required."
    ]);
    exit;
}

// Delete only own comment
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM comments WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $comment_id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "Comment deleted successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Comment not found or not yours."
        ]);
    }
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to delete comment."
    ]);
}

mysqli_stmt_close($stmt);
?>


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

if (!$post_id) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Valid Post ID required."
    ]);
    exit;
}

// Remove user's like
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM likes WHERE user_id = ? AND post_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $user_id, $post_id);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "Like removed successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Like not found."
        ]);
    }
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to remove like."
    ]);
}

mysqli_stmt_close($stmt);
?>

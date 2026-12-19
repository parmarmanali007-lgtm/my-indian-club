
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

// Check uploaded image
if (!isset($_FILES["post_image"]) ||
    $_FILES["post_image"]["error"] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "status" => "error",
        "message" => "Please select an image."
    ]);
    exit;
}

$file = $_FILES["post_image"];

// Check file size (5 MB)
if ($file["size"] > 5 * 1024 * 1024) {
    echo json_encode([
        "status" => "error",
        "message" => "Image must be below 5 MB."
    ]);
    exit;
}

// Validate image
$imageInfo = getimagesize($file["tmp_name"]);

if ($imageInfo === false) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid image file."
    ]);
    exit;
}

$allowedTypes = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

$mime = $imageInfo["mime"];

if (!isset($allowedTypes[$mime])) {
    echo json_encode([
        "status" => "error",
        "message" => "Only JPG, PNG and WEBP allowed."
    ]);
    exit;
}

// Generate unique file name
$extension = $allowedTypes[$mime];
$fileName = bin2hex(random_bytes(16)) . "." . $extension;

$uploadDir = "../../uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$filePath = $uploadDir . $fileName;

// Save image
if (!move_uploaded_file($file["tmp_name"], $filePath)) {
    echo json_encode([
        "status" => "error",
        "message" => "Image upload failed."
    ]);
    exit;
}

// Insert post with image
$user_id = $_SESSION["user_id"];
$content = trim($_POST["content"] ?? "");

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO posts (user_id, content, image)
     VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "iss",
    $user_id,
    $content,
    $fileName
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Post image uploaded successfully.",
        "post_id" => mysqli_insert_id($conn),
        "image" => $fileName
    ]);
} else {
    unlink($filePath);

    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Unable to create post."
    ]);
}

mysqli_stmt_close($stmt);
?>

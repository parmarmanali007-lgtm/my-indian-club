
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

// Check uploaded file
if (!isset($_FILES["profile_image"]) ||
    $_FILES["profile_image"]["error"] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "status" => "error",
        "message" => "Please select a valid image."
    ]);
    exit;
}

$file = $_FILES["profile_image"];

// Check file size (2 MB)
if ($file["size"] > 2 * 1024 * 1024) {
    echo json_encode([
        "status" => "error",
        "message" => "Image must be below 2 MB."
    ]);
    exit;
}

// Validate actual image type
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

// Create unique file name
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

// Update database
$stmt = mysqli_prepare(
    $conn,
    "UPDATE users SET profile_image = ? WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "si",
    $fileName,
    $_SESSION["user_id"]
);

if (mysqli_stmt_execute($stmt) &&
    mysqli_stmt_affected_rows($stmt) >= 0) {

    echo json_encode([
        "status" => "success",
        "message" => "Profile image uploaded successfully.",
        "image" => $fileName
    ]);

} else {
    unlink($filePath);

    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database update failed."
    ]);
}

mysqli_stmt_close($stmt);
?>


<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "my_indian_club";
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $database, $port);

// Set Character Encoding
mysqli_set_charset($conn, "utf8mb4");

?>

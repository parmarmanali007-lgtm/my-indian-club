<?php
session_start();

include "../../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $message = "Please fill all fields.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, username, email, password, role
             FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $user["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["name"] = $user["name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                $message = "Login Successful!";
            } else {
                $message = "Invalid Email or Password.";
            }

        } else {
            $message = "Invalid Email or Password.";
        }

        mysqli_stmt_close($stmt);
    }
}

echo $message;
?>

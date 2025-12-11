<?php
session_start();
require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check USERS TABLE
    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {

        $stmt->bind_result($hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {

            // Save session properly
            $_SESSION['email'] = $email;

            header("Location: home.php");  // MUST be .php
            exit();

        } else {
            echo "<script>alert('Incorrect Password'); window.location='login.html';</script>";
        }

    } else {
        echo "<script>alert('Email not found! Register first.'); window.location='register.html';</script>";
    }
}
?>

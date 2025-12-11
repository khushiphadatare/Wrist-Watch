<?php
// contact_process.php

// 1. Database connection settings
$host = "localhost";        // usually localhost
$user = "root";             // your MySQL username
$pass = "";                 // your MySQL password (often empty in XAMPP)
$dbname = "wristworld_db";  // <<< change to your database name

// 2. Connect to MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Check if form is submitted using POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get and sanitize input
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Basic server-side validation
    $errors = [];

    if ($name === '' || strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }

    if ($message === '' || strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters.";
    }

    if (!empty($errors)) {
        // If errors, show them simply (you can design this later)
        echo "<h3>There were some problems:</h3>";
        echo "<ul>";
        foreach ($errors as $e) {
            echo "<li>" . htmlspecialchars($e) . "</li>";
        }
        echo "</ul>";
        echo '<a href="contact.html">Go back to Contact page</a>';
        exit;
    }

    // 4. Insert into database (using prepared statement)
    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        // Success message
        echo "<h2>Thank you! Your message has been sent.</h2>";
        echo '<a href="contact.html">Go back to Contact page</a>';
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

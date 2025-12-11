<?php
require_once "connection.php"; // Include DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize input
    $fullName = trim($_POST['fullName']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $city     = trim($_POST['city']);
    $state    = trim($_POST['state']);
    $pincode  = trim($_POST['pincode']);
    $gender   = trim($_POST['gender']);
    $password = trim($_POST['password']);

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (fullName, email, phone, address, city, state, pincode, gender, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $fullName, $email, $phone, $address, $city, $state, $pincode, $gender, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registration successful!');
                window.location.href='register.html';
              </script>";
    } else {
        if ($conn->errno == 1062) {
            echo "<script>
                    alert('Email already registered!');
                    window.location.href='register.html';
                  </script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>

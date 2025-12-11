<?php
session_start();
require_once "connection.php";

// If user not logged in
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user data
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    die("User not found.");
}

$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        background: #f0f2f5;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .profile-card {
        background: #fff;
        width: 420px;
        max-width: 90%;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    .title {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 25px;
        color: #333;
    }

    .info-box {
        margin: 12px 0;
        padding: 12px 15px;
        background: #f7f9fc;
        border-left: 4px solid #0d6efd;
        border-radius: 6px;
        text-align: left;
    }

    .info-label {
        font-weight: bold;
        color: #444;
        display: block;
        margin-bottom: 4px;
    }

    .info-value {
        font-size: 15px;
        color: #333;
    }

    .logout-btn {
        width: 100%;
        padding: 12px;
        margin-top: 25px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .logout-btn:hover {
        background: #b02a37;
    }

    @media (max-width: 500px) {
        .profile-card {
            padding: 20px;
        }
    }
</style>
</head>

<body>

<div class="profile-card">
    <div class="title">User Profile</div>

    <div class="info-box">
        <span class="info-label">Name:</span>
        <span class="info-value"><?= htmlspecialchars($user['fullName']); ?></span>
    </div>

    <div class="info-box">
        <span class="info-label">Email:</span>
        <span class="info-value"><?= htmlspecialchars($user['email']); ?></span>
    </div>

    <div class="info-box">
        <span class="info-label">Phone:</span>
        <span class="info-value"><?= htmlspecialchars($user['phone']); ?></span>
    </div>

    <div class="info-box">
        <span class="info-label">Address:</span>
        <span class="info-value">
            <?= htmlspecialchars($user['address']); ?>, 
            <?= htmlspecialchars($user['city']); ?>, 
            <?= htmlspecialchars($user['state']); ?> - 
            <?= htmlspecialchars($user['pincode']); ?>
        </span>
    </div>

    <div class="info-box">
        <span class="info-label">Gender:</span>
        <span class="info-value"><?= htmlspecialchars($user['gender']); ?></span>
    </div>

    <!-- Single logout form -->
    <form action="logout.php" method="post">
        <button class="logout-btn" type="submit">Logout</button>
    </form>
</div>

</body>
</html>

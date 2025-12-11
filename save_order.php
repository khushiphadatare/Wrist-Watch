<?php
require_once "connection.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $watch_name     = $_POST['watch_name'];
    $quantity       = $_POST['quantity'];
    $customer_name  = $_POST['customer_name'];
    $email          = $_POST['email'];
    $phone          = $_POST['phone'];
    $address        = $_POST['address'];
    $paymentMethod  = $_POST['paymentMethod'];

    $sql = "INSERT INTO orderform 
            (watch_name, quantity, customer_name, email, phone,  address, paymentMethod)
            VALUES 
            ('$watch_name', '$quantity', '$customer_name', '$email', '$phone',   '$address', '$paymentMethod')";

    if(mysqli_query($conn, $sql)){
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>

<?php
require_once "connection.php";

// Check if POST data exists
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $watch_name = $_POST['watchName'];
    $watch_price = $_POST['watchPrice'];
    $cust_name = $_POST['custName'];
    $cust_email = $_POST['custEmail'];
    $cust_phone = $_POST['custPhone'];
    $delivery_date = $_POST['deliveryDate'];
    $cust_address = $_POST['custAddress'];

    // Validate empty fields
    if(empty($watch_name) || empty($watch_price) || empty($cust_name) ||
        empty($cust_email) || empty($cust_phone) || empty($delivery_date) || empty($cust_address))
    {
        die("All fields are required.");
    }

    // Insert into database
    $sql = "INSERT INTO orders 
            (watch_name, watch_price, customer_name, email, phone, delivery_date, address)
            VALUES 
            ('$watch_name', '$watch_price', '$cust_name', '$cust_email', '$cust_phone', '$delivery_date', '$cust_address')";

    if(mysqli_query($conn, $sql)){
        header("Location: payment.html?watch=$watch_name&price=$watch_price");
exit();

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

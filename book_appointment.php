<?php
require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form inputs
    $store_id       = $_POST['store_id'];
    $customer_name  = $_POST['customer_name'];
    $phone          = $_POST['phone'];
    $service        = $_POST['service'];
    $booking_date   = $_POST['booking_date'];

    // Insert query
    $sql = "INSERT INTO appointments (store_id, customer_name, phone, service, booking_date) 
            VALUES ('$store_id', '$customer_name', '$phone', '$service', '$booking_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Appointment booked successfully!');
                window.location.href='appointments.php?store_id=$store_id';
              </script>";
    } else {
        echo "<script>
                alert('Error while booking appointment.');
                window.location.href='appointments.php?store_id=$store_id';
              </script>";
    }
}
?>

<?php
require_once "connection.php";

if(!isset($_GET['store_id'])){
    die("Store ID missing.");
}

$store_id = $_GET['store_id'];

$store_sql = "SELECT store_name FROM stores WHERE id = $store_id";
$store_res = mysqli_query($conn, $store_sql);

if(mysqli_num_rows($store_res) == 0){
    die("Store not found.");
}

$store = mysqli_fetch_assoc($store_res);

$sql = "SELECT * FROM appointments WHERE store_id = $store_id ORDER BY booking_date DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $store['store_name']; ?> - Appointments</title>
<style>
/* Full page flex container to center content */
body, html {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Main container */
.container {
    width: 90%;
    max-width: 800px;
}

/* Headings */
h2, h3 {
    color: #0d6efd;
    text-align: center;
    margin-bottom: 20px;
}

/* Back Link */
a {
    text-decoration: none;
    color: #0d6efd;
    font-weight: 500;
    display: inline-block;
    margin-bottom: 20px;
}

a:hover {
    text-decoration: underline;
}

/* Appointment Box */
.appoint-box {
    background-color: #fff;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 12px;
    border: 1px solid #ddd;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.appoint-box p {
    margin: 6px 0;
}

/* Form */
form {
    background-color: #fff;
    padding: 30px;
    border-radius: 12px;
    border: 1px solid #ddd;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    max-width: 500px;
    width: 100%;
    margin: 0 auto;
}

/* Form Elements */
form div {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #555;
}

input[type="text"], input[type="date"] {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
}

input[type="text"]:focus, input[type="date"]:focus {
    border-color: #0d6efd;
    outline: none;
}

/* Button */
button {
    width: 100%;
    background-color: #0d6efd;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 500;
    transition: background-color 0.2s;
}

button:hover {
    background-color: #0b5ed7;
}

/* Responsive */
@media(max-width: 600px){
    .container {
        width: 95%;
    }
    form {
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="container">
    <h2>Appointments for: <span><?php echo $store['store_name']; ?></span></h2>
    <a href="stores.php">← Back to Stores</a>

    <?php 
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){ ?>
            
            <div class="appoint-box">
                <p><strong>Name:</strong> <?php echo $row['customer_name']; ?></p>
                <p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>
                <p><strong>Service:</strong> <?php echo $row['service']; ?></p>
                <p><strong>Date:</strong> <?php echo $row['booking_date']; ?></p>
            </div>

    <?php 
        }
    }else{
        echo "<p style='text-align:center;'>No appointments found for this store.</p>";
    }
    ?>

    <h3>Book an Appointment</h3>
    <form action="book_appointment.php" method="POST">
        <input type="hidden" name="store_id" value="<?php echo $store_id; ?>">

        <div>
            <label for="customer_name">Your Name:</label>
            <input type="text" id="customer_name" name="customer_name" required>
        </div>

        <div>
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" required>
        </div>

        <div>
            <label for="service">Service Required:</label>
            <input type="text" id="service" name="service" required>
        </div>

        <div>
            <label for="booking_date">Date:</label>
            <input type="date" id="booking_date" name="booking_date" required>
        </div>

        <div>
            <button type="submit">Book Appointment</button>
        </div>
    </form>
</div>

</body>
</html>

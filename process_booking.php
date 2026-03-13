<?php
session_start();
require_once('admin/inc/db_config.php');

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debugging: Check if the POST data is being received correctly
    error_log('Form data received: ' . print_r($_POST, true));

    // Retrieve form data
    $package_id = $_POST['package_id'];
    $user_id = $_POST['user_id'];  // Make sure user_id is being passed correctly
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    // Generate a unique purchase order ID
    $purchase_order_id = "order_" . uniqid();

    
    error_log("Variables: package_id=$package_id, user_id=$user_id, name=$name, email=$email, phone=$phone, message=$message, purchase_order_id=$purchase_order_id");

    // Insert the booking into the database with 'pending' status
    $sql = "INSERT INTO bookings (package_id, user_id, name, email, phone, message, purchase_order_id, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        // Debugging: Log error if prepare fails
        error_log('Prepare failed: ' . mysqli_error($con));
        die("Error: Could not prepare the SQL query.");
    }

    // Bind parameters
    mysqli_stmt_bind_param($stmt, 'iisssss', $package_id, $user_id, $name, $email, $phone, $message, $purchase_order_id);

   
    error_log('SQL query: ' . $sql);

    if (mysqli_stmt_execute($stmt)) {
        // Booking was successful, log the success and redirect to the payment page
        error_log('Booking successful for user ID: ' . $user_id);

        // Redirect to initiate the payment process
        echo "<script>
            alert('Booking successful! Please proceed with the payment.');
            window.location.href = 'initiate_package_payment.php?purchase_order_id=" . urlencode($purchase_order_id) . "'; // Redirect to the payment initiation page
        </script>";
    } else {
        // If the query failed
        error_log('Booking failed: ' . mysqli_stmt_error($stmt)); // Log detailed error

        echo "<script>
            alert('Booking failed, please try again.');
            window.location.href = 'booking.php?package_id=$package_id'; // Redirect back to the booking page
        </script>";
    }

    // Close the statement
    mysqli_stmt_close($stmt);
}
?>

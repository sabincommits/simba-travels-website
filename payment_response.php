<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('admin/inc/db_config.php');

// Ensure `pidx` and other parameters are received in the GET request
if (!isset($_GET['pidx'])) {
    die("Error: Invalid payment response.");
}

$pidx = $_GET['pidx'];
$purchase_order_id = htmlspecialchars($_GET['purchase_order_id']);
$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    die("Error: Missing user information.");
}

// Debugging: Log the received parameters
error_log("Received pidx: $pidx, purchase_order_id: $purchase_order_id, user_id: $user_id");

// Verify payment with Khalti
$khalti_secret_key = 'f3f6d5626cc6452c8f184c9f94ce8085';
$validation_url = 'https://a.khalti.com/api/v2/epayment/lookup/';

$ch = curl_init($validation_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Key $khalti_secret_key",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['pidx' => $pidx]));
$response = curl_exec($ch);
curl_close($ch);

// Debugging: Log the response from Khalti API
error_log("Khalti response: " . print_r($response, true));

$response_data = json_decode($response, true);

// Check if payment verification was successful
if (!isset($response_data['status']) || $response_data['status'] !== 'Completed') {
    // Debugging: Log failure of payment verification
    error_log("Payment verification failed. Response Data: " . print_r($response_data, true));
    die("Payment verification failed.");
}

// If the payment is successful, update the booking status
$update_query = "UPDATE bookings SET status = 'paid' WHERE purchase_order_id = ? AND user_id = ?";
$stmt = mysqli_prepare($con, $update_query);

if (!$stmt) {
    // Log the detailed MySQL error if the query preparation fails
    error_log("MySQL Error: " . mysqli_error($con));
    die("Error: Could not prepare update query.");
}

mysqli_stmt_bind_param($stmt, "si", $purchase_order_id, $user_id);
$update_result = mysqli_stmt_execute($stmt);

// Debugging: Log whether the update was successful
if (!$update_result) {
    error_log("Failed to execute update query: " . mysqli_stmt_error($stmt));
} else {
    error_log("Booking status updated to 'paid' for purchase_order_id: $purchase_order_id and user_id: $user_id");
}

mysqli_stmt_close($stmt);

// Now retrieve the booking_id for the successful booking
$select_query = "SELECT id FROM bookings WHERE purchase_order_id = ? AND user_id = ?";
$stmt = mysqli_prepare($con, $select_query);
if (!$stmt) {
    // Log error if prepare fails
    error_log('Prepare failed for selecting booking: ' . mysqli_error($con));
    die("Error retrieving booking details.");
}

mysqli_stmt_bind_param($stmt, "si", $purchase_order_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$booking) {
    // Log error if no booking is found
    error_log("No booking found for purchase_order_id: $purchase_order_id and user_id: $user_id");
    die("Error: Booking not found.");
}

$booking_id = $booking['id'];  // This is the actual booking ID

// Redirect to index.php after successful payment
header("Location: index.php?booking_id=" . urlencode($booking_id));
exit();
?>

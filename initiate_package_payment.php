<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require('admin/inc/db_config.php');


if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}


if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error: Invalid request.");
}


if (!isset($_SESSION['userLogin']) || $_SESSION['userLogin'] !== true) {
    die("Error: You must be logged in.");
}


$user_id = $_SESSION['userId'];
$package_id = intval($_POST['package_id']);
$user_name = htmlspecialchars(trim($_POST['name']));
$user_email = htmlspecialchars(trim($_POST['email']));
$user_phone = htmlspecialchars(trim($_POST['phone']));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));


error_log("Received data: user_id=$user_id, package_id=$package_id, user_name=$user_name, user_email=$user_email, user_phone=$user_phone, message=$message");


$package_query = "SELECT * FROM packages WHERE id = ?";
$stmt = mysqli_prepare($con, $package_query);


if (!$stmt) {
    error_log("Error preparing SQL query for fetching package details: " . mysqli_error($con));
    die("Error preparing SQL query.");
}

mysqli_stmt_bind_param($stmt, 'i', $package_id);
mysqli_stmt_execute($stmt);
$package_result = mysqli_stmt_get_result($stmt);
$package = mysqli_fetch_assoc($package_result);
mysqli_stmt_close($stmt);


if (!$package) {
    error_log("Package not found for package_id: $package_id");
    die("Error: Package not found.");
} else {
    error_log("Package details fetched: " . print_r($package, true));
}

$package_price = $package['price'];
$purchase_order_id = "order_" . uniqid();

// Insert Booking in Database (Pending)
$insert_query = "INSERT INTO bookings (user_id, package_id, price, name, email, phone, status, message, purchase_order_id) 
                 VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?)";

$stmt = mysqli_prepare($con, $insert_query);

if (!$stmt) {
    error_log("Error preparing SQL query for inserting booking: " . mysqli_error($con));
    die("Error preparing SQL query.");
}

mysqli_stmt_bind_param($stmt, "iissssss", $user_id, $package_id, $package_price, $user_name, $user_email, $user_phone, $message, $purchase_order_id);
$insert_result = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);


if (!$insert_result) {
    error_log("Error inserting booking into database: " . mysqli_error($con));
    die("Error inserting booking into database.");
} else {
    error_log("Booking successfully inserted with purchase_order_id: $purchase_order_id");
}

// Khalti Payment
$khalti_secret_key = 'f3f6d5626cc6452c8f184c9f94ce8085';
$khalti_payment_url = 'https://a.khalti.com/api/v2/epayment/initiate/';

// Prepare payment data
$payment_data = [
    "return_url" => "http://localhost/fyp/payment_response.php?user_id=$user_id",
    "cancel_url" => "http://localhost/fyp/booking.php",
    "website_url" => "http://localhost/fyp/",
    "amount" => $package_price * 100, // Khalti requires paisa
    "purchase_order_id" => $purchase_order_id,
    "purchase_order_name" => "Simba Travels Package Booking",
    "customer_info" => [
        "name" => $user_name,
        "email" => $user_email,
        "phone" => $user_phone
    ]
];

// Debugging: Log the payment data being sent to Khalti
error_log("Payment data: " . print_r($payment_data, true));

// Initiate Khalti payment
$ch = curl_init($khalti_payment_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Key $khalti_secret_key",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payment_data));
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);


error_log("Khalti API response: $response");

$response_data = json_decode($response, true);

if ($http_code == 200 && isset($response_data['payment_url'])) {
    
    error_log("Payment initiation successful. Redirecting to payment URL: " . $response_data['payment_url']);
    header("Location: " . $response_data['payment_url']);
    exit();
} else {
    
    error_log("Khalti payment initiation failed. Response: " . print_r($response_data, true));
    echo "<h3>Khalti Error</h3>";
    echo "<pre>";
    print_r($response_data);
    echo "</pre>";
    echo "Error: " . ($response_data['error_key'] ?? "Unexpected error. Please try again.");
}
?>

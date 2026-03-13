<?php
session_start();
require_once('admin/inc/db_config.php');


echo "<script>console.log('Session Status: " . (session_status() == PHP_SESSION_ACTIVE ? "Active" : "Not Active") . "');</script>";

if (isset($_SESSION)) {
    foreach ($_SESSION as $key => $value) {
        echo "<script>console.log('Session " . $key . ": " . $value . "');</script>";
    }
} else {
    echo "<script>console.log('No session data found');</script>";
}

// --- Check if the user is logged in ---
if (!isset($_SESSION['userLogin']) || $_SESSION['userLogin'] !== true) {
    echo "<h5 class='text-center'>You must be logged in to book a package.</h5>";
    exit;
}

$user_id = $_SESSION['userId']; // Get the user ID from the session

// --- Check if the package_id is passed via the URL ---
if (isset($_GET['package_id'])) {
    $package_id = $_GET['package_id'];

    // Fetch the package details
    $sql = "SELECT * FROM packages WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $package_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {
        // Package details
        $package_name = $row['name'];
        $package_price = $row['price'];
        $package_image = $row['image'];
    } else {
        echo "<h5 class='text-center'>Package not found!</h5>";
        exit;
    }
} else {
    echo "<h5 class='text-center'>Package ID not provided!</h5>";
    exit;
}

// --- Fetch user details ---
$sql_user = "SELECT * FROM users WHERE id = ?";
$stmt_user = mysqli_prepare($con, $sql_user);
mysqli_stmt_bind_param($stmt_user, 'i', $user_id);
mysqli_stmt_execute($stmt_user);
$res_user = mysqli_stmt_get_result($stmt_user);
$user = mysqli_fetch_assoc($res_user);



// Ensure the user array is valid
if (isset($user['name'])) {
    $user_name = $user['name'];
} else {
    // Handle the case where the user data is not found or incomplete
    $user_name = '';  // Default empty value for name field
}
if (isset($user['email'])) {
    $user_email = $user['email'];
} else {
    $user_email = '';
}

if (isset($user['phone'])) {
    $user_phone = $user['phone'];
} else {
    $user_phone = '';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simba Travels - Booking</title>
    <?php require('inc/links.php') ?>
</head>
<body class="bg-light"> 

    <?php require('inc/header.php') ?>  <!-- HEADER -->

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">Booking for: <?php echo $package_name; ?></h2>
        <div class="h-line bg-dark"></div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Package Details -->
            <div class="col-md-6">
                <img src="images/packages/<?php echo $package_image; ?>" class="img-fluid rounded" alt="Package Image">
                <h3><?php echo $package_name; ?></h3>
                <p>Price: NRP <?php echo $package_price; ?></p>
            </div>

            <!-- User Booking Form -->
            <div class="col-md-6">
                <form action="initiate_package_payment.php" method="POST">
                    <input type="hidden" name="package_id" value="<?php echo $package_id; ?>">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $user_name; ?>" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Your Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $user_email; ?>" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Your Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo $user_phone; ?>" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message (Optional)</label>
                        <textarea class="form-control" id="message" name="message"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>

    <?php require('inc/footer.php') ?>  <!-- FOOTER -->

</body>
</html>

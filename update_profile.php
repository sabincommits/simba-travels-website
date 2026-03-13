<?php

session_start();


if (!isset($_SESSION['userId'])) {
    echo 'not_logged_in';
    exit;
}

require('admin/inc/db_config.php');


$userID = $_SESSION['userId'];


if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['dob']) && isset($_POST['address'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $dob = mysqli_real_escape_string($con, $_POST['dob']);
    $address = mysqli_real_escape_string($con, $_POST['address']);

    
    $query = "UPDATE users SET name = '$name', email = '$email', phone = '$phone', dob = '$dob', address = '$address' WHERE id = '$userID'";
    if (mysqli_query($con, $query)) {
        echo '1';  
    } else {
        echo '0';  
    }
} else {
    echo '0'; 
}
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

if (isset($_POST['register'])) {
    $data = filteration($_POST);

    // Check for empty required fields
    if (
        empty($data['name']) || empty($data['email']) || empty($data['phone']) ||
        empty($data['dob']) || empty($data['address']) || empty($data['pass']) ||
        empty($data['cpassword'])
    ) {
        echo 'empty_fields';
        exit;
    }

    // Validate passwords match
    if ($data['pass'] !== $data['cpassword']) {
        echo 'pass_mismatch';
        exit;
    }

    // Check if user already exists
    $u_exist = select("SELECT * FROM `users` WHERE `email` = ? LIMIT 1", [$data['email']], "s");
    if (mysqli_num_rows($u_exist) > 0) {
        echo 'email_already';
        exit;
    }

    // Hash password
    $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);

    // Insert user
    $query = "INSERT INTO `users`(`name`, `email`, `phone`, `dob`, `address`, `password`) VALUES (?, ?, ?, ?, ?, ?)";
    $values = [$data['name'], $data['email'], $data['phone'], $data['dob'], $data['address'], $enc_pass];

    if (insert($query, $values, 'ssssss')) {
        echo '1';
    } else {
        echo '0';
    }
}


if (isset($_POST['login'])) {
    $data = filteration($_POST);

    $u_exist = select("SELECT * FROM `users` WHERE `email` = ? LIMIT 1", [$data['email']], "s");

    if (mysqli_num_rows($u_exist) == 0) {
        echo 'inv_email';
        exit;
    }

    $u_fetch = mysqli_fetch_assoc($u_exist);

    if (password_verify($data['pass'], $u_fetch['password'])) {
        session_start();
        $_SESSION['userLogin'] = true;
        $_SESSION['userId'] = $u_fetch['id'];
        $_SESSION['userName'] = $u_fetch['name'];
        echo '1';
    } else {
        echo 'inv_pass';
    }
}
?>

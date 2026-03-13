<?php
session_start();
if (!isset($_SESSION['userId'])) {
    header('Location: login.php');
    exit;
}

require('admin/inc/db_config.php');

$userID = $_SESSION['userId'];
$query = "SELECT * FROM users WHERE id = '$userID'";
$result = mysqli_query($con, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $profile_user = mysqli_fetch_assoc($result); // Renamed from $user
} else {
    echo "<p>User not found.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <?php require('inc/links.php'); ?>
    <style>
                body {
            background-color: #f0f2f5;
            font-family: "Montserrat", sans-serif;
        }

        .profile-container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .profile-container h3 {
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 30px;
            text-align: center;
            color: #333;
        }

        .profile-form .form-group {
            margin-bottom: 20px;  /* 👈 Adds vertical spacing between fields */
        }

        .profile-form .form-group label {
            font-weight: 600;
            color: #555;
        }

        .profile-form .form-control {
            border-radius: 8px;
            padding: 12px 14px;
            border: 1px solid #ccc;
            box-shadow: none;
            transition: border-color 0.3s;
        }

        .profile-form .form-control:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
        }

        .profile-form button[type="submit"] {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s ease;
        }

        .profile-form button[type="submit"]:hover {
            background-color: #0056b3;
        }

    </style>
</head>
<body>

<?php require('inc/header.php'); ?>

<div class="container">
    <div class="profile-container">
        <h3>Your Profile</h3>
        <form class="profile-form" id="updateProfileForm">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name"
                       value="<?php echo htmlspecialchars($profile_user['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?php echo htmlspecialchars($profile_user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone"
                       value="<?php echo htmlspecialchars($profile_user['phone']); ?>" required>
            </div>
            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" class="form-control" id="dob" name="dob"
                       value="<?php echo htmlspecialchars($profile_user['dob']); ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3"
                          required><?php echo htmlspecialchars($profile_user['address']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
</div>

<?php require('inc/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#updateProfileForm').on('submit', function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            url: 'update_profile.php',
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response === '1') {
                    alert('Profile updated successfully');
                } else {
                    alert('Failed to update profile');
                }
            }
        });
    });
</script>

</body>
</html>

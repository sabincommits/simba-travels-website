<?php
session_start();

if (!isset($_SESSION['userId'])) {
    header('Location: login.php');
    exit;
}

require('admin/inc/db_config.php');
$userID = $_SESSION['userId'];

$query = "SELECT * FROM bookings WHERE user_id = '$userID'";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <?php require('inc/links.php'); ?> <!-- Bootstrap, fonts, etc. -->
    <style>
    html, body {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
        font-family: 'Segoe UI', sans-serif;
        background-color: #f5f7fa;
    }

    /* Main content container grows to fill available space */
    .container {
        max-width: 960px;
        margin-top: 60px;
        margin-bottom: 60px;
        flex: 1 0 auto; /* grow & shrink allowed */
    }

    .table-container {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0,0,0,0.05);
    }

    h3 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 600;
        color: rgb(0, 3, 7);
    }

    table th {
        background-color: #e9ecef;
        color: #000;
        font-weight: 600;
    }

    table td, table th {
        vertical-align: middle;
    }

    .no-bookings {
        text-align: center;
        font-size: 18px;
        color: #555;
        margin-top: 50px;
    }

    /* Footer styling to prevent shrinking and stick to bottom */
    footer {
        flex-shrink: 0;
    }
</style>

</head>
<body>

<?php require('inc/header.php'); ?>

<div class="container">
    <div class="table-container">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <h3>Your Bookings</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Package ID</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Booking Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['package_id']) ?></td>
                                <td>Rs. <?= htmlspecialchars($row['price']) ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td><?= htmlspecialchars($row['booking_date']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="no-bookings">No bookings found.</p>
        <?php endif; ?>
    </div>
</div>

<?php require('inc/footer.php'); ?>

</body>
</html>

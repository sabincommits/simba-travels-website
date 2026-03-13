<?php
require('inc/essentials.php');
adminLogin();
require('inc/db_config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Package Inquiries</title>
    <?php require('inc/links.php'); ?>
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 bg-dark border-top border-3 border-secondary" id="dashboard-menu">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container-fluid flex-lg-column align-items-stretch">
                    <h4 class="mt-2 text-light">ADMIN PANEL</h4>
                    <button class="navbar-toggler mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#adminDropdown">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="adminDropdown">
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="dashboard.php">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="user_queries.php">User Queries</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="whattoexpect.php">What To Expect</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="packages.php">Packages</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="package_inquiries.php">Package Inquiries</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 ms-auto p-4" style="margin-top: 70px;">
            <h3 class="mb-4">Package Inquiries</h3>

            <?php
            // Modify the query to fetch status as well
            $query = "SELECT * FROM bookings ORDER BY booking_date DESC";
            $result = mysqli_query($con, $query);
            ?>

            <div class="table-responsive">
                <table class="table table-bordered bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Package ID</th>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Booking Date</th>
                            <th>Status</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['package_id'] ?></td>
                                    <td><?= $row['user_id'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['phone'] ?></td>
                                    <td><?= $row['message'] ?></td>
                                    <td><?= $row['booking_date'] ?></td>
                                    <td><?= $row['status'] ?></td> <!-- Display status here -->
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">No inquiries found.</td> 
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require('inc/script.php'); ?>
</body>
</html>

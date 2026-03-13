<?php
require('inc/essentials.php');
adminLogin();
require('inc/db_config.php'); // Ensure this file establishes the $con connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Dashboard</title>
    <link rel="stylesheet" href="css/common.css">
    <?php require('inc/links.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">Dashboard Overview</h3>

            <div class="row mb-4">
                <?php
                // Total Bookings
                $bookings_query = "SELECT COUNT(*) AS total_bookings FROM bookings";
                $bookings_result = mysqli_query($con, $bookings_query);
                if ($bookings_result) {
                    $bookings_data = mysqli_fetch_assoc($bookings_result);
                    $total_bookings = $bookings_data['total_bookings'];
                } else {
                    error_log("Error executing bookings query: " . mysqli_error($con));
                    $total_bookings = 0; 
                }

                // Total Revenue 
                $revenue_query = "SELECT SUM(price) AS total_revenue FROM bookings WHERE status IN ('half-paid', 'paid')";
                $revenue_result = mysqli_query($con, $revenue_query);
                if ($revenue_result) {
                    $revenue_data = mysqli_fetch_assoc($revenue_result);
                    $total_revenue = $revenue_data['total_revenue'] ?? 0;
                } else {
                    error_log("Error executing revenue query: " . mysqli_error($con));
                    $total_revenue = 0; 
                }

                // Total Users
                $users_query = "SELECT COUNT(*) AS total_users FROM users";
                $users_result = mysqli_query($con, $users_query);
                if ($users_result) {
                    $users_data = mysqli_fetch_assoc($users_result);
                    $total_users = $users_data['total_users'];
                } else {
                    error_log("Error executing users query: " . mysqli_error($con));
                    $total_users = 0; 
                }

                // Most Popular Bookings (Package)
                $popular_package_query = "SELECT package_id, COUNT(*) AS booking_count FROM bookings GROUP BY package_id ORDER BY booking_count DESC LIMIT 5";
                $popular_package_result = mysqli_query($con, $popular_package_query);
                $popular_packages = [];
                while ($row = mysqli_fetch_assoc($popular_package_result)) {
                    $popular_packages[] = $row;
                }

                // Bookings by Status
                $status_query = "SELECT status, COUNT(*) AS count FROM bookings GROUP BY status";
                $status_result = mysqli_query($con, $status_query);
                $status_data = [];
                while ($row = mysqli_fetch_assoc($status_result)) {
                    $status_data[] = $row;
                }

                // Prepare data for the pie chart
                $labels = [];
                $data = [];
                foreach ($status_data as $status) {
                    $labels[] = $status['status'];
                    $data[] = $status['count'];
                }
                ?>

                <!-- Total Bookings Card -->
                <div class="col-md-4 mb-3">
                    <div class="card text-dark bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Bookings</h5>
                            <p class="card-text fs-4"><?= $total_bookings; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue Card -->
                <div class="col-md-4 mb-3">
                    <div class="card text-dark bg-pastel-blue h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Revenue</h5>
                            <p class="card-text fs-4">NPR <?= number_format($total_revenue, 2); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Total Users Card -->
                <div class="col-md-4 mb-3">
                    <div class="card text-dark bg-lightgrey h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="card-text fs-4"><?= $total_users; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Most Popular Bookings (Package) -->
                <div class="col-md-6 mb-3">
                    <div class="card text-dark bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Most Popular Bookings</h5>
                            <ul>
                                <?php foreach ($popular_packages as $package): ?>
                                    <li>Package ID: <?= $package['package_id']; ?> - <?= $package['booking_count']; ?> Bookings</li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Bookings by Status (Pie Chart) -->
                <div class="col-md-6 mb-3">
                    <div class="card text-dark bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Bookings by Status</h5>
                            <canvas id="pieChart" style="max-height: 400px;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Render the pie chart -->
                <script>
                    var ctx = document.getElementById('pieChart').getContext('2d');
                    var pieChart = new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: <?php echo json_encode($labels); ?>, // Status labels
                            datasets: [{
                                label: 'Booking Status',
                                data: <?php echo json_encode($data); ?>, // Count of each status
                                backgroundColor: [
                                    '#FF5733', 
                                    '#33FF57', 
                                    '#3357FF', 
                                    '#FF33A6'  
                                ],
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(tooltipItem) {
                                            return tooltipItem.label + ': ' + tooltipItem.raw;
                                        }
                                    }
                                }
                            }
                        }
                    });
                </script>

            </div>

        </div>
    </div>
</div>

<?php require('inc/script.php'); ?>
</body>
</html>

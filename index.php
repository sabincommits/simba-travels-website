<?php 
session_start();
require('admin/inc/db_config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simba Travels - HOME</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/> 
    <?php require('inc/links.php') ?>
    <style>
        *{    
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            /
            font-style: normal;  
        }
        .h-font{
           font-family: 'Montserrat', sans-serif;
        }
        
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-light"> 

    <?php require('inc/header.php') ?>  <!-- HEADER -->

    <!-- Carousel -->
    <div class="container-fluid px-lg-4 mt-4">
        <div class="swiper swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="../images/carousel/1.png" style="width: 650px; height: 650px; object-fit: cover;" class="w-100 d-block" alt="Carousel 1">
                </div>
                <div class="swiper-slide">
                    <img src="../images/carousel/2.png" style="width: 650px; height: 650px; object-fit: cover;" class="w-100 d-block" alt="Carousel 2">
                </div>
                <div class="swiper-slide">
                    <img src="../images/carousel/3.png" style="width: 650px; height: 650px; object-fit: cover;" class="w-100 d-block" alt="Carousel 3">
                </div>
                <div class="swiper-slide">
                    <img src="../images/carousel/4.png" style="width: 650px; height: 650px; object-fit: cover;" class="w-100 d-block" alt="Carousel 4">
                </div>
                <div class="swiper-slide">
                    <img src="../images/carousel/5.png" style="width: 650px; height: 650px; object-fit: cover;" class="w-100 d-block" alt="Carousel 5">
                </div>
            </div>
        </div>
    </div>

<!-- PACKAGES -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">PACKAGES</h2>
<div class="container">
    <div class="row">
        <?php
            $packages = select("SELECT * FROM packages WHERE status = 1 ORDER BY created_at DESC LIMIT 3", [], "");
            if(mysqli_num_rows($packages) > 0){
                while($row = mysqli_fetch_assoc($packages)){
                    $imagePath = !empty($row['image']) ? $row['image'] : 'default-package.jpg';

                    echo '
                    <div class="col-lg-4 col-md-6 my-3 d-flex">
                        <div class="card border-0 shadow w-100 h-100 d-flex flex-column">
                            <img src="images/packages/'.$imagePath.'" class="card-img-top" style="height: 220px; object-fit: cover;" alt="'.$row['name'].'">
                            <div class="card-body d-flex flex-column">
                                <h5>'.$row['name'].'</h5>
                                <h6 class="mb-4">NRP '.number_format($row['price'], 2).'</h6>
                                <div class="features mb-4">
                                    <h6 class="mb-1">What to Expect</h6>';

                    $expect_query = "SELECT e.name 
                                    FROM expect e 
                                    INNER JOIN package_expects pe ON e.id = pe.expect_id 
                                    WHERE pe.package_id = ?";
                    $expects = select($expect_query, [$row['id']], 'i');

                    if(mysqli_num_rows($expects) > 0){
                        while($ex = mysqli_fetch_assoc($expects)){
                            echo '<span class="badge rounded-pill bg-warning text-dark text-wrap me-1 mb-1">'.htmlspecialchars($ex['name']).'</span>';
                        }
                    } else {
                        echo '<span class="text-muted">No expectations listed</span>';
                    }

                    echo '
                                </div>
                            </div>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo '<p class="text-center">No packages available at the moment.</p>';
            }
        ?>
        <div class="col-lg-12 text-center mt-5">
            <a href="package.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Packages</a>
        </div>
    </div>
</div>



  <!-- WHAT TO EXPECT -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">WHAT TO EXPECT</h2>
<div class="container">
    <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
        <?php
            $expects = select("SELECT icon, name FROM expect ORDER BY id ASC LIMIT 5", [], "");
            if(mysqli_num_rows($expects) > 0){
                while($row = mysqli_fetch_assoc($expects)){
                    echo '
                    <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-3 my-3">
                        <img src="images/expect/'.$row['icon'].'" width="80px" alt="'.htmlspecialchars($row['name']).' Icon">
                        <h5 class="mt-3">'.htmlspecialchars($row['name']).'</h5>
                    </div>
                    ';
                }
            } else {
                echo '<p class="text-center">No expectations available.</p>';
            }
        ?>
        <div class="col-lg-12 text-center mt-5">
            <a href="expect.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More</a>
        </div>
    </div>
</div>


    <?php require('inc/footer.php') ?>  <!-- FOOTER -->

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".swiper-container", {
            spaceBetween: 30,
            effect: "fade",
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
            }
        });
    </script>
</body>
</html>

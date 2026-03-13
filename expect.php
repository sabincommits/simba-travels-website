<!DOCTYPE html>
<html lang="end">
<head>
    <meta charset="UTF-8">
    <meta https-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simba Travels - What To Expect</title>
    <?php require('inc/links.php') ?>
</head>
<body class="bg-light"> 

     <?php require('inc/header.php') ?>  <!-- HEADER -->

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">WHAT TO EXPECT</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
        Here you can see what to expect being a customer with us. <br>
        The services & comodities are listed below.
        </p>
    </div>

    <div class="container">
        <div class="row">
            <?php 
                $res = selectAll('expect');
                $path = EXPECT_IMG_PATH;

                while($row=mysqli_fetch_assoc($res)){
                    echo<<<data
                        <div class="col-lg-4 col-md-6 mb-5 px-4">
                            <div class="bg-white rounded shadow p-4 border-top border-4 border-dark" style="transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)';" >
                                <div class="d-flex align-items-center mb-2">
                                    <img src="$path$row[icon]" width="40px">
                                    <h5 class="m-0 ms-3">$row[name]</h5>
                                </div>
                                <p>$row[description]</p>
                            </div>
                        </div>
                    data;
                }
            ?>
        </div>
    </div>    

     <?php require('inc/footer.php') ?>  <!-- FOOTER -->

</body>
</html>
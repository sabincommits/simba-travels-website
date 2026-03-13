<!DOCTYPE html>
<html lang="end">
<head>
    <meta charset="UTF-8">
    <meta https-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simba Travels - Contact</title>
    <?php require('inc/links.php') ?>

    <link rel="stylesheet" href="css/common.css">

</head>
<body class="bg-light"> 

     <?php require('inc/header.php') ?>  <!-- HEADER -->

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">Contact Us</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
        Here you can contact  us. <br>
        </p>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-6 mb-5 px-4 order-2">
                <div class="bg-white rounded shadow p-4" >
                    <iframe class="w-100 rounded mb-4" height="320px" src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d561.7043143505514!2d83.96519637738857!3d28.208456381435756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sen!2snp!4v1743663164934!5m2!1sen!2snp" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    
                    <h5>Address</h5>
                    <a href="https://maps.app.goo.gl/VimCgUmSJiPm16eW7" target="_blank" class="d-inline-block text-decoration-none text-dark mb-2">
                        
                        <i class="bi bi-geo-alt-fill"></i>    Lakeside, Pokhara
                    </a>
                    
                    <h5 class="mt-4">Call Us</h5>
                    <a href="tel: +977946484435" class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-telephone-fill"></i> +977946484435
                    </a>

                    <h5 class="mt-4">Email</h5>
                    <a href="mailto: strsabin09@gmail.com" class="d-inline-block mb-2 text-decoration-none text-dark"></a>
                        <i class="bi bi-envelope-fill"></i> simbatravels22@gmail.com
                    </a>
                    </div>
            </div>
            <div class="col-lg-12 col-md-6 mb-5 px-4 order-1">
                <div class="bg-white rounded shadow p-4">
                    <form method="POST">
                        <h5>Send a message</h5>
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500">Name</label>
                            <input name="name" required type="text" class="form-control shadow-none"> 
                        </div> 
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500">Email</label>
                            <input name="email" required type="email" class="form-control shadow-none"> 
                        </div> 
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500">Subject</label>
                            <input name="subject" required type="text" class="form-control shadow-none"> 
                        </div> 
                        <div class="mt-3">
                            <label class="form-label" style="font-weight: 500">Message</label>
                            <textarea name="message" required class="form-control shadow-none" rows="5" style="resize:none"></textarea>
                        </div> 
                        <button type="submit" name="send" class="btn btn-dark shadow-none mt-3">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </div>   
    
    
    <?php
        if (isset($_POST['send'])) 
        {
            $frm_data = filteration($_POST);

            $q = "INSERT INTO `user_queries`(`name`, `email`, `subject`, `message`) VALUES (?,?,?,?)";
            $values = [$frm_data['name'],$frm_data['email'],$frm_data['subject'],$frm_data['message']];

            $res = insert($q,$values,'ssss');
            if($res==1){
                alert('success','Mail sent');
            }
            else{
                alert('error','Server Down! Try again later.');
            }
        }
    ?>

     <?php require('inc/footer.php') ?>  <!-- FOOTER -->

</body>
</html>
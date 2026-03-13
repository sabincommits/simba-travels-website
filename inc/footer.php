<div class="container-fluid bg-white mt-5">
    <div class="row">
        <div class="col-lg-4 p4">
            <h3 class="h-font fw-bold fs-3 mb-2 mt-3">Simba Travels</h3>
            
        </div>
        <div class="col-lg-4 p4">
            <h5 class="mb-3 mt-3">Links</h5>
            <a href="index.php" class="d-inline-block mb-2 text-dark text-decoration-none">Home</a> <br>
            <a href="package.php" class="d-inline-block mb-2 text-dark text-decoration-none">Packages</a> <br>
            <a href="expect.php" class="d-inline-block mb-2 text-dark text-decoration-none">What To Expect</a> <br>
            <a href="contact.php" class="d-inline-block mb-2 text-dark text-decoration-none">Contact Us</a> <br>
            <a href="about.php" class="d-inline-block mb-2 text-dark text-decoration-none">About Us</a> <br>
        </div>
        
    </div>
</div>

<h6 class="text-center bg-dark text-white p-3 m-0">Designed & Developed by Simba Travels</h6>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<script>

    function setActive();
    {
        let navbar = document.getElementById('nav-bar');
        let a_tags = navbar.getElementsByTagName('a');

        for(i=0; i<a_tags.lengthl; i++){
            let file= a_tags(i).href.split('/').pop();
            let file_name = file.split('.')[0];
            if(document.location.href.indexOf(file_name)>=0){
                a_tags[i].classList.add('active');
            }
        }
    }
    setActive();



</script>


<script>
    // Register
    let register_form = document.querySelector('#register_form');

    register_form.addEventListener('submit', function (e) {
        e.preventDefault();

        let data = new FormData(register_form);
        data.append('register', '');

        console.log("Register Form Data:");
        for (var pair of data.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/login_register.php", true);

        xhr.onload = function () {
            let response = this.responseText.trim();
            console.log("Server Response (Register):", response);

            if (response === 'email_already') {
                alert("Email already exists!");
            } else if (response === 'pass_mismatch') {
                alert("Passwords do not match!");
            } else if (response === '1') {
                alert("Registration Successful!");
                register_form.reset();
                var registerModal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
                registerModal.hide();
            } else {
                alert("Registration Failed!");
            }
        }

        xhr.send(data);
    });

    // Login
    let login_form = document.querySelector('#login_form');

    login_form.addEventListener('submit', function (e) {
        e.preventDefault();

        let data = new FormData(login_form);
        data.append('login', '');

        console.log("Login Form Data:");
        for (var pair of data.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/login_register.php", true);

        xhr.onload = function () {
            let response = this.responseText.trim();
            console.log("Server Response (Login):", response);

            if (response === 'inv_email') {
                alert("Invalid Email!");
            } else if (response === 'inv_pass') {
                alert("Incorrect Password!");
            } else if (response === '1') {
                alert("Login Successful!");
                login_form.reset();
                var loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
                loginModal.hide();
                window.location.reload();
            } else {
                alert("Login Failed!");
            }
        }

        xhr.send(data);
    });
</script>

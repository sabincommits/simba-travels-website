
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - What To Expect </title>
    <?php require('inc/links.php'); ?>
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

<?php require('inc/header.php');?>


    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">WHAT TO EXPECT</h3>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="card-title m-0">What To Expect</h5>
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#expect-s">
                        <i class="bi bi-plus-square"></i> Add
                    </button>
                </div>              

                        <div class="table-responsive-md" style="height: 450px; overflow-y: scroll;">
                            <table class="table table-hover border">
                                <thead>
                                    <tr class="bg-dark text-light">
                                    <th scope="col">#</th>
                                    <th scope="col">Icon</th>
                                    <th scope="col">Name</th>
                                    <th scope="col" width="40%">Description</th>
                                    <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="expect-data">
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>




            </div>
        </div>
    </div>

<!-- what to expect modal -->

    <div class="modal fade" id="expect-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel">
        <div class="modal-dialog">
            <form id="expect_s_form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Expectations</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" name="expect_name" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Icon</label>
                            <input type="file" name="expect_icon" accept=".jpg, .png" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="expect_desc" class="form-control shadow-none" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                        <button type="submit" class="btn custom-bg shadow-none">SUBMIT</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <?php require('inc/script.php'); ?>

    <script>
        let expect_s_form = document.getElementById('expect_s_form');
        expect_s_form.addEventListener('submit',function(e){
            e.preventDefault();
            add_expect();
        });

        function add_expect()
        {
            let data = new FormData()
            data.append('name', expect_s_form.elements['expect_name'].value);
            data.append('icon', expect_s_form.elements['expect_icon'].files[0]);
            data.append('description', expect_s_form.elements['expect_desc'].value);
            data.append('add_expect','');
            console.log("Sending form data...");

            let xhr = new XMLHttpRequest();
            xhr.open("POST","ajax/whattoexpect.php",true);

            xhr.onload = function(){
                console.log("Response:", this.responseText);
                document.activeElement.blur();  
                var myModal = document.getElementById('expect-s');
                var modal = bootstrap.Modal.getInstance(myModal);
                modal.hide();


                if(this.responseText == 'inv_img'){
                    alert('error','Only PNG & JPG images are allowed!');
                }   
                else if(this.responseText == 'inv_size'){
                    alert('error','Image should be less than 2MB!');
                }
                else if(this.responseText == 'upd_failed'){
                    alert('error','Image upload failed. Server Down!');
                }
                else{
                    alert('success','New expect added!');
                    expect_s_form.reset();
                    get_expect();
                }
            }
            xhr.send(data);
        }


        function get_expect(){
        let xhr = new XMLHttpRequest();
        xhr.open ("POST", "ajax/whattoexpect.php", true);
        xhr.setRequestHeader ('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function(){
            document.getElementById('expect-data').innerHTML = this.responseText;
        }
        xhr.send('get_expect');

        }

        function rem_expect(val){
            let xhr = new XMLHttpRequest();
            xhr.open ("POST", "ajax/whattoexpect.php",true);
            xhr.setRequestHeader ('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function(){
                if(this.responseText==1){
                    alert('success', 'Expect removed!');
                    get_expect();
                }
                else if(this.responseText == 'room_added'){
                    alert('error', 'Expect is added in the package!');
                }
                else{
                    alert('error', 'Server down!');
                }
            }
            xhr.send('rem_expect='+val);
        }


        window.onload = function(){
            get_expect();
        }


        
    
    </script>
</body>
</html>
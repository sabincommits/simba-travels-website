<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Packages</title>
    <?php require('inc/links.php'); ?>
    <?php require('inc/db_config.php'); ?>
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">PACKAGES</h3>

            <!-- Add Package Form -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Add New Package</h5>
                    <form id="package_form">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Package Name</label>
                            <input type="text" name="package_name" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Image</label>
                            <input type="file" name="package_image" accept=".jpg, .png" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Price</label>
                            <input type="number" name="package_price" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="package_desc" class="form-control shadow-none" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">What To Expect</label>
                            <div id="expects-list" class="border rounded p-2" style="height: 150px; overflow-y: auto;">
                                
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark shadow-none">Add Package</button>
                    </form>
                </div>
            </div>

            <!-- Display Added Packages -->
            <div class="row" id="packages_data">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title m-0">Added Packages</h5>
                        <div class="table-responsive-md" style="height: 450px; overflow-y: scroll;">
                            <table class="table table-hover border">
                                <thead>
                                    <tr class="bg-dark text-light">
                                        <th scope="col">#</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Expects</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="packages-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require('inc/script.php'); ?>

<script>
    let package_form = document.getElementById('package_form');
    package_form.addEventListener('submit',function(e){
        e.preventDefault();
        add_package();
    });

    function add_package()
    {
        if(package_form.elements['package_price'].value <= 0){
            alert('Price must be greater than 0');
            return;
        }
        
        let data = new FormData();
        data.append('name', package_form.elements['package_name'].value);
        data.append('price', package_form.elements['package_price'].value);
        data.append('description', package_form.elements['package_desc'].value);
        data.append('image', package_form.elements['package_image'].files[0]);

        let expects = [];
        let checkboxes = package_form.querySelectorAll('input[name="expects[]"]:checked');
        checkboxes.forEach(function(checkbox) {
            expects.push(checkbox.value);
        });
        data.append('expects', expects);

        data.append('add_package','');

        let xhr = new XMLHttpRequest();
        xhr.open("POST","ajax/packages.php",true);

        xhr.onload = function(){
            if(this.responseText == 1){
                alert('Package Added!');
                package_form.reset();
                get_packages(); 
            } else if(this.responseText == 'inv_img'){
                alert('Only PNG, JPG images allowed!');
            } else if(this.responseText == 'inv_size'){
                alert('Image should be less than 2MB!');
            } else if(this.responseText == 'upd_failed'){
                alert('Image upload failed!');
            } else {
                alert('Server Error!');
            }
        }
        xhr.send(data);
    }

    function get_packages(){
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/packages.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onload = function(){
            document.getElementById('packages-data').innerHTML = this.responseText;
        }
        xhr.send('get_packages');
    }

    function get_expects() {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/packages.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onload = function(){
            document.getElementById('expects-list').innerHTML = this.responseText;
        }
        xhr.send('get_expects');
    }

    function rem_package(id){
        if(confirm('Are you sure you want to delete this package?')){
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/packages.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function(){
                if(this.responseText.trim() == '1'){
                    alert('Package Deleted!');
                    get_packages();
                } else {
                    alert('Failed to delete package!');
                }
            }
            xhr.send('rem_package='+id);
        }
    }

    window.onload = function() {
        get_packages();
        get_expects();
    }
</script>

</body>
</html>

<?php

  
if (!defined('SITE_URL')) {
    define('SITE_URL', 'http://127.0.0.1/fyp/');
}

if (!defined('EXPECT_IMG_PATH')) {
    define('EXPECT_IMG_PATH', SITE_URL . 'images/expect/');
}

if (!defined('PACKAGE_FOLDER')) {
    define('PACKAGE_FOLDER', '../images/packages/');
}

if (!defined('PACKAGE_IMG_PATH')) {
    define('PACKAGE_IMG_PATH', '../images/packages/');
}

if (!defined('PACKAGE_UPLOAD_FOLDER')) {
    define('PACKAGE_UPLOAD_FOLDER', '../images/packages/');
}

if (!defined('UPLOAD_IMAGE_PATH')) {
    define('UPLOAD_IMAGE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/fyp/images/');
}

if (!defined('EXPECT_FOLDER')) {
    define('EXPECT_FOLDER', 'expect/');
}


if (!function_exists('adminLogin')) {
    function adminLogin()
    {
        session_start();
        if(!(isset($_SESSION["adminLogin"]) && $_SESSION["adminLogin"]==true)){
            echo"<script>
                window.location.href='index.php';
            </script>";
        }
        session_regenerate_id(true);
    }
}

if (!function_exists('redirect')) {
    function redirect($url) {
        echo"
            <script>
                window.location.href='$url';
            </script>
        ";
    }
}

if (!function_exists('uploadImage')) {
    function uploadImage($image,$folder){
        $valid_mime = ['image/jpeg','image/png','image/webp'];
        $img_mime = $image['type'];

        if(!in_array($img_mime, $valid_mime)){
            return 'inv_img'; //invalid image mime or format
        }
        else if(($image['size']/(1024*1024))>2){
            return 'inv_size'; //invalid size greater than 2mb
        }
        else{
            $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
            $rname = 'IMG'.random_int(11111, 99999).".$ext";

            $img_path = UPLOAD_IMAGE_PATH.$folder.$rname;
            if (move_uploaded_file($image['tmp_name'],$img_path)){
                return $rname;
            }
            else{
                return 'upd_failed';
            }
        }
    }
}

if (!function_exists('deleteImage')) {
    function deleteImage($image, $folder)
    {
            if(unlink(UPLOAD_IMAGE_PATH.$folder.$image)){
                return true;
            }
            else{
                return false;
           }
    }
}

if (!function_exists('alert')) {
    function alert($type,$msg){

        $bs_class = ($type == "success" ) ? "alert-success" : "alert-danger";

        echo <<<alert
            <div class="container mt-3">
                <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
                    <strong class="me-3">$msg</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        alert;
    }
}

?>
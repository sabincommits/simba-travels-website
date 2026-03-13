<?php


    require('../inc/db_config.php');
    require('../inc/essentials.php');
    adminLogin();

    //new expect database ma add garcha
    if(isset($_POST['add_expect'])){
        $frm_data = filteration($_POST);
        $img_r = uploadImage($_FILES['icon'], EXPECT_FOLDER);

        if($img_r == 'inv_img'){
            echo $img_r;
        }else if($img_r == 'inv_size'){
            echo $img_r;
        }else if($img_r == 'upd_failed'){
            echo $img_r;
        }
        else{
            //inserts image icon, name and description into expect table
            $q = " INSERT INTO `expect`(`icon`, `name`, `description`) VALUES (?,?,?)";  
            $values = [$img_r,$frm_data['name'],$frm_data['description']];
            $res = insert($q, $values, 'sss');
            echo $res;
        }
        exit();
    }

    //helps to display all expect items in a tabular format
    if(isset($_POST['get_expect'])){
        $res = selectAll('expect');
        $i=1;
        $path= EXPECT_IMG_PATH;

        while($row = mysqli_fetch_assoc($res)){
            echo <<<data
            <tr class="align-middle">
                <td>$i</td>
                <td><img src="$path$row[icon]" width="100px"></td>
                <td>$row[name]</td>
                <td>$row[description]</td>
                <td>
                    <button type="button" onclick="rem_expect($row[id])" class="btn btn-danger btn-sm shadow-none">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            </tr>
            data; 
            $i++;
        }
        exit();
    }

    //deletes specific expect ani tesko image
    if (isset($_POST['rem_expect'])) {
        $frm_data = filteration($_POST);
        $values = [$frm_data['rem_expect']];

        $pre_q = "SELECT * FROM `expect` WHERE `id`=?" ;
        $res = select($pre_q, $values, 'i');
        $img = mysqli_fetch_assoc($res);


        if(deleteImage($img['icon'], EXPECT_FOLDER)){
            $q = "DELETE FROM `expect` WHERE `id` = ?";
            $res = delete($q, $values, 'i');
            echo $res;
            }
            else{
                echo 0;
            }
        }
    




?>
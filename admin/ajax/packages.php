<?php

require('../inc/db_config.php');
require('../inc/essentials.php');

if(isset($_POST['get_expects'])){           //fetches what to expect from expect table to include in packages
    $res = selectAll('expect');   
    $output = '';

    while($row = mysqli_fetch_assoc($res)){
        $output .= <<<data
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" value="{$row['id']}" id="expect{$row['id']}" name="expects[]">
            <label class="form-check-label" for="expect{$row['id']}">
                <i class="bi {$row['icon']}"></i> {$row['name']}
            </label>
        </div>
        data;
    }

    echo $output;
}


//For adding new package ani image handle garcha
if(isset($_POST['add_package'])){               

    $frm_data = filteration($_POST);
    $img_r = uploadImage($_FILES['image'], 'packages/');

    if($img_r == 'inv_img' || $img_r == 'inv_size' || $img_r == 'upd_failed'){
        echo $img_r;
        exit;
    }

    $values = [$frm_data['name'], $img_r, $frm_data['price'], $frm_data['description']];
    $res = insert("INSERT INTO `packages` (`name`, `image`, `price`, `description`) VALUES (?, ?, ?, ?)", $values, 'ssis');

    if($res){
        $package_id = mysqli_insert_id($con);

        if(!empty($frm_data['expects'])){
            $expects = explode(',', $frm_data['expects']);   //checkboxed values haru comma seperated string ma store garcha
            foreach($expects as $expect_id){
                insert("INSERT INTO `package_expects` (`package_id`, `expect_id`) VALUES (?, ?)", [$package_id, $expect_id], 'ii');
            }
        }

        echo 1;
    } else {
        echo 0;
    }
}

//Packages table bata data fetch garera admin panel ma table format ma display garcha
if(isset($_POST['get_packages'])){
    $res = selectAll('packages');
    $i = 1;
    $output = '';

    while($row = mysqli_fetch_assoc($res)){
        $expects = '';

        //expect ra package_expects table bata euta specific package_id ko whattoexpect name haru nikalcha
        $expect_q = select("SELECT e.name FROM `expect` e      
                            INNER JOIN `package_expects` pe ON e.id = pe.expect_id 
                            WHERE pe.package_id = ?", [$row['id']], 'i');  

        while($expect = mysqli_fetch_assoc($expect_q)){
            $expects .= "<span class='badge bg-info text-dark mb-1'>{$expect['name']}</span><br>";
        }

        $output .= <<<data
        <tr>
            <td>{$i}</td>
            <td><img src="../images/packages/{$row['image']}" width="100px"></td>
            <td>{$row['name']}</td>
            <td>NPR {$row['price']}</td>
            <td>{$row['description']}</td>
            <td>{$expects}</td>
            <td>
                <button onclick="rem_package({$row['id']})" class="btn btn-danger btn-sm shadow-none">
                    Delete
                </button>
            </td>
        </tr>
        data;

        $i++;
    }

    echo $output;
}

//deletes package and its image 
if(isset($_POST['rem_package'])){
    $frm_data = filteration($_POST);

    
    $package_res = select("SELECT `image` FROM `packages` WHERE `id` = ?", [$frm_data['rem_package']], 'i');
    $img = mysqli_fetch_assoc($package_res);

    if(deleteImage($img['image'], 'packages/')){
        $res = delete("DELETE FROM `packages` WHERE `id`=?", [$frm_data['rem_package']], 'i');
        delete("DELETE FROM `package_expects` WHERE `package_id`=?", [$frm_data['rem_package']], 'i');
        
        echo $res;
    } else {
        echo 0;
    }
}

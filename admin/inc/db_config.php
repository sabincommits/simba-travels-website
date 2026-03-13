<?php

    $hname= 'localhost';
    $user= 'root';
    $pass= '';
    $db= 'simba';

    $con = mysqli_connect($hname,$user,$pass,$db);


    if(!$con){
        die('Cannont Connect To The Database'.mysqli_connect_error());
    }

// FILTERATION OF DATA IN $DATA 

if(!function_exists('filteration')){    
    function filteration($data){
        if (is_array($data)) {
            foreach($data as $key => $value){                               
                $data[$key] = trim($value);                         // trim()                  //remove extra spaces
                $data[$key] = stripslashes($value);                 // stripslashes()         //backslashes are removed
                $data[$key] = htmlspecialchars($value);             // htmlspecialchars()      //special characters are converted to html entities
                $data[$key] = strip_tags($value);                   // strip_tags()            //removes html tags 
            }
        } else {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            $data = strip_tags($data);
        }
        return $data;
    }
}
    
//Securely execute SELECT database queries
if (!function_exists('select')) {
    function select($sql,$values,$datatypes){
        $con=$GLOBALS['con'];
            
        if($stmt = mysqli_prepare($con,$sql)){    // executes (if) query is prepare with con
            if (!empty($values) && !empty($datatypes)) {
                mysqli_stmt_bind_param($stmt, $datatypes, ...$values); //(...) splat operator which helps to dynamically pass multiple values to bind_param
            }
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                mysqli_stmt_close($stmt); // closing prepare statement
                return $result;

            }else{
                mysqli_stmt_close($stmt);
                die("Query was unable to execute- Select"); 
            }
            

        }else{
            die("Query was unable to preapred- Select");    
        }
    }
}    

//securely execure insert queries
if (!function_exists('insert')) {
    function insert($sql, $values, $datatypes){
        $con = $GLOBALS['con'];
        if($stmt = mysqli_prepare($con, $sql)){
            mysqli_stmt_bind_param($stmt, $datatypes,...$values);
            if(mysqli_stmt_execute($stmt)){
            $res = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $res;
            }else{
                mysqli_stmt_close($stmt);
                die("Query cannot be executed - Insert");
            }

        }else{
            die("Query cannot be executed - Insert");

        }
            
    }
}    

//securely execute update queries
if (!function_exists('update')) {
    function update($sql,$values,$datatypes){
        $con=$GLOBALS['con'];
            
        if($stmt = mysqli_prepare($con,$sql)){    
            mysqli_stmt_bind_param($stmt,$datatypes,...$values);  //(...) splat operator which helps to dynamically pass multiple values to bind_param
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_affected_rows($stmt);
                mysqli_stmt_close($stmt); 
                return $result;

            }else{
                mysqli_stmt_close($stmt);
                die("Query was unable to execute- Update"); 
            }
            

        }else{
            die("Query was unable to preapred- Update");    
        }
    }
}

//securely execute delete queries
if (!function_exists('delete')) {
    function delete($sql,$values,$datatypes){
        $con=$GLOBALS['con'];
            
        if($stmt = mysqli_prepare($con,$sql)){    
            mysqli_stmt_bind_param($stmt,$datatypes,...$values);  //(...) splat operator which helps to dynamically pass multiple values to bind_param
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_affected_rows($stmt);
                mysqli_stmt_close($stmt); 
                return $result;

            }else{
                mysqli_stmt_close($stmt);
                die("Query was unable to execute- Delete"); 
            }
            

        }else{
            die("Query was unable to preapred- Delete");    
        }
    }
}

//helps to get all columns and rows from a specific table
if (!function_exists('selectAll')) {
    function selectAll($table){
        $con = $GLOBALS['con'];
        $query = "SELECT * FROM `$table`"; 
        $res = mysqli_query($con, $query);
    
        if(!$res){
            die("SQL Error: " . mysqli_error($con));
        }
    
        return $res;
    }
}    
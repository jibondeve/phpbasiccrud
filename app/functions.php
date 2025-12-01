<?php

function create($sql){

    return connection()->query($sql);

}

function show($table, $order = 'DESC'){

    return connection()->query("SELECT * FROM $table ORDER by id $order");
}

function find($table, $id){
    return connection()->query("SELECT * FROM users WHERE id ='$id'");

}

function update($sql){
    connection()->query($sql);
}

function delete($table, $id ){
    connection()->query("DELETE FROM $table WHERE id ='$id'");
    header('location:index.php');
    return msg('Data Deleted Success', 'success');
    
}

function move($image){
    $image_name = $image['name'];
    $image_name_tmp = $image['tmp_name'];

    $image_name_arr = explode('.', $image_name);
    $image_ext = end($image_name_arr);
    $unique_name = md5(time().rand()). "." . $image_ext;
    $unique_name = uniqid("photo_").".". $image_ext;

    move_uploaded_file($image_name_tmp, "uploads/users/" . $unique_name);
    return $unique_name;

}

function msg($text, $type = 'danger'){
    return $msg = "<p class='alert alert-$type'>$text<button class='close' data-bs-dismiss='alert'>&times;</button></p>";

}

function old($value){
    if(isset($value)){
        echo $value;
    }

}
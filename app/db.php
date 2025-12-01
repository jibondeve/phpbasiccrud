<?php

$host = "localhost";
$username = "root";
$password = "";
$database_name = "jibon";

function connection(){
    global $host, $username, $password, $database_name;
    $connect = new mysqli($host, $username, $password, $database_name);
    return $connect;
}

?>
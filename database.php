<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "demo_api";

$connect = new mysqli($server, $username, $password, $database);

if($connect->connect_error){
    die ("connect failed" . $connect->connect_error);
}
echo "connect success";


?>
<?php

$servername = "localhost";//server name by default
$username = "root";//by default root,username for phpmyadmin
$password = "";//no password, empty
$dbname = "library_management_system";//database name
//this is used to craete connection, it is a function
$conn = mysqli_connect($servername, $username, $password, $dbname);
if($conn){
    //echo "database connection established successfully";
}else{
    die("Error message".mysqli_connect_error());//built in function
}


?>